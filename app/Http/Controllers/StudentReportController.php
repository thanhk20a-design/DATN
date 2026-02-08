<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StudentReportController extends Controller
{
    /**
     * Hiển thị trang báo cáo học viên
     */
    public function index()
    {
        $activePage = 'student-report';
        $classes = Classroom::orderBy('name')
            ->where('status', 'active')
            ->get();
        
        return view('student-report.index', compact('activePage', 'classes'));
    }

    /**
     * API: Lấy danh sách học viên theo lớp
     */
    public function getStudentsByClass(Request $request)
    {
        $classId = $request->query('class_id');

        if (!$classId) {
            return response()->json(['error' => 'class_id required'], 400);
        }

        $classroom = Classroom::find($classId);
        if (!$classroom) {
            return response()->json(['error' => 'Class not found'], 404);
        }

        $students = $classroom->students()
            ->select('id', 'full_name', 'parent_name', 'parent_phone')
            ->orderBy('full_name')
            ->get();

        return response()->json([
            'class_id' => $classId,
            'class_name' => $classroom->name,
            'students' => $students,
        ]);
    }

    /**
     * API: Lấy dữ liệu chuyên cần của học viên
     */
    public function getAttendanceReport(Request $request)
    {
        $studentId = $request->query('student_id');
        $classId = $request->query('class_id');
        \Log::info("Attendance report requested for student: {$studentId}, class: {$classId}");

        if (!$studentId) {
            return response()->json(['error' => 'student_id required'], 400);
        }

        $student = Student::find($studentId);
        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        $query = Attendance::where('student_id', $studentId);
        
        if ($classId) {
            $query->where('class_id', $classId);
        } else {
            // Nếu không có clase, lấy tất cả attendance của học viên
            if ($student->class_id) {
                $query->whereIn('class_id', [$student->class_id]);
            }
        }

        $attendances = $query->with(['classroom', 'session', 'schedule'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Tính toán thống kê chuyên cần
        $totalSessions = $attendances->count();
        $presentCount = $attendances->where('status', 'present')->count();
        $absentCount = $attendances->where('status', 'absent')->count();
        $lateCount = $attendances->where('status', 'late')->count();
        $excusedCount = $attendances->where('status', 'excused')->count();

        $attendanceRate = $totalSessions > 0 
            ? round(($presentCount / $totalSessions) * 100, 2)
            : 0;

        // Dữ liệu chuyên cần theo tháng
        $attendanceByMonth = $attendances->groupBy(function ($item) {
            return $item->created_at->format('Y-m');
        })->map(function ($group) {
            return [
                'present' => $group->where('status', 'present')->count(),
                'absent' => $group->where('status', 'absent')->count(),
                'late' => $group->where('status', 'late')->count(),
                'excused' => $group->where('status', 'excused')->count(),
                'total' => $group->count(),
            ];
        });

        return response()->json([
            'student' => [
                'id' => $student->id,
                'full_name' => $student->full_name,
            ],
            'summary' => [
                'total_sessions' => $totalSessions,
                'present' => $presentCount,
                'absent' => $absentCount,
                'late' => $lateCount,
                'excused' => $excusedCount,
                'attendance_rate' => $attendanceRate,
            ],
            'by_month' => $attendanceByMonth,
            'records' => $attendances->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'created_at' => $attendance->created_at->format('d/m/Y H:i'),
                    'status' => $attendance->status,
                    'classroom_name' => $attendance->classroom?->name ?? 'N/A',
                    'notes' => $attendance->notes,
                ];
            }),
        ]);
    }

    /**
     * API: Lấy báo cáo điểm của học viên
     */
    public function getGradeReport(Request $request)
    {
        $studentId = $request->query('student_id');
        $classId = $request->query('class_id');

        if (!$studentId) {
            return response()->json(['error' => 'student_id required'], 400);
        }

        $student = Student::find($studentId);
        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        $query = Grade::where('student_id', $studentId);

        if ($classId) {
            $query->where('class_id', $classId);
        } else {
            // Nếu không có classId, lấy tất cả grades của học viên
            if ($student->class_id) {
                $query->where('class_id', $student->class_id);
            }
        }

        $grades = $query->with(['teacher', 'classroom', 'schedule'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        \Log::info("Grade report for student {$studentId}, class {$classId}: " . $grades->count() . " grades found");

        // Tính toán thống kê điểm
        $averageScore = $grades->count() > 0 
            ? round($grades->whereNotNull('score')->avg('score'), 2)
            : 0;

        $highestScore = $grades->count() > 0 
            ? $grades->whereNotNull('score')->max('score')
            : 0;

        $lowestScore = $grades->count() > 0 
            ? $grades->whereNotNull('score')->min('score')
            : 0;

        // Phân loại điểm (thang điểm 0-10)
        // < 5: yếu, 5-<6.5: trung bình, 6.5-7.9: khá, 8-9: giỏi, > 9: xuất sắc
        $gradesNotNull = $grades->whereNotNull('score');
        $gradeDistribution = [
            'xuat_sac' => $gradesNotNull->where('score', '>', 9)->count(), // > 9 - Xuất sắc
            'gioi' => $gradesNotNull->whereBetween('score', [8, 9])->count(), // 8-9 - Giỏi
            'kha' => $gradesNotNull->whereBetween('score', [6.5, 7.9])->count(), // 6.5-7.9 - Khá
            'trung_binh' => $gradesNotNull->whereBetween('score', [5, 6.4])->count(), // 5-<6.5 - Trung bình
            'yeu' => $gradesNotNull->where('score', '<', 5)->count(), // < 5 - Yếu
        ];

        // Điểm theo môn học (nếu có schedule)
        $scoreBySubject = $grades->groupBy(function ($grade) {
            return $grade->schedule?->subject_id ?? 'unknown';
        })->map(function ($group) {
            $scores = $group->pluck('score');
            return [
                'count' => $group->count(),
                'average' => round($scores->avg(), 2),
                'highest' => $scores->max(),
                'lowest' => $scores->min(),
            ];
        });

        // Tiến bộ điểm qua thời gian (30 ngày gần nhất)
        $recentGrades = $grades->filter(function ($grade) {
            return $grade->created_at->diffInDays(now()) <= 30 && $grade->score !== null;
        })->sortBy('created_at')->values();

        $progressData = $recentGrades->map(function ($grade) {
            return [
                'date' => $grade->created_at->format('d/m/Y'),
                'score' => $grade->score,
                'notes' => $grade->notes,
            ];
        })->values();

        return response()->json([
            'student' => [
                'id' => $student->id,
                'full_name' => $student->full_name,
            ],
            'summary' => [
                'total_grades' => $grades->count(),
                'average_score' => $averageScore,
                'highest_score' => $highestScore,
                'lowest_score' => $lowestScore,
            ],
            'distribution' => $gradeDistribution,
            'by_subject' => $scoreBySubject,
            'progress' => $progressData,
            'records' => $grades->map(function ($grade) {
                return [
                    'id' => $grade->id,
                    'created_at' => $grade->created_at->format('d/m/Y'),
                    'score' => $grade->score ?? 'N/A',
                    'teacher_name' => $grade->teacher?->full_name ?? 'N/A',
                    'classroom_name' => $grade->classroom?->name ?? 'N/A',
                    'notes' => $grade->notes ?? '',
                ];
            })->filter(function ($record) {
                // Loại bỏ các bản ghi không có điểm (để tránh hiển thị các điểm chưa nhập)
                return $record['score'] !== 'N/A';
            })->values(),
        ]);
    }

    /**
     * API: Lấy dữ liệu tiến bộ của học viên
     */
    public function getProgressChart(Request $request)
    {
        $studentId = $request->query('student_id');
        $classId = $request->query('class_id');
        
        if (!$studentId) {
            return response()->json(['error' => 'student_id required'], 400);
        }

        $student = Student::find($studentId);
        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        // Lấy điểm từ 60 ngày qua
        $gradesQuery = Grade::where('student_id', $studentId)
            ->where('created_at', '>=', now()->subDays(60));
        
        if ($classId) {
            $gradesQuery->where('class_id', $classId);
        } else {
            if ($student->class_id) {
                $gradesQuery->where('class_id', $student->class_id);
            }
        }
        
        $grades = $gradesQuery->orderBy('created_at', 'asc')->get();

        // Ghép nhóm theo tuần
        $weeklyData = $grades->groupBy(function ($grade) {
            return $grade->created_at->format('W'); // Tuần
        })->map(function ($group) {
            $scores = $group->pluck('score');
            return [
                'week' => 'Tuần ' . $group->first()->created_at->format('W'),
                'average' => round($scores->avg(), 2),
                'count' => $group->count(),
                'trend' => 'stable', // sẽ tính toán sau
            ];
        })->values();

        // Tính toán xu hướng (so sánh với tuần trước)
        $weeklyDataWithTrend = $weeklyData->map(function ($item, $index) use ($weeklyData) {
            if ($index === 0) {
                $trend = 'stable';
            } else {
                $prevAverage = $weeklyData[$index - 1]['average'];
                $diff = $item['average'] - $prevAverage;
                if ($diff > 2) {
                    $trend = 'up';
                } elseif ($diff < -2) {
                    $trend = 'down';
                } else {
                    $trend = 'stable';
                }
            }
            $item['trend'] = $trend;
            return $item;
        });

        // Attendance trend (chuyên cần)
        $attendances = Attendance::where('student_id', $studentId)
            ->where('created_at', '>=', now()->subDays(60))
            ->get();

        $weeklyAttendance = $attendances->groupBy(function ($attendance) {
            return $attendance->created_at->format('W');
        })->map(function ($group) {
            $total = $group->count();
            $present = $group->where('status', 'present')->count();
            $absent = $group->where('status', 'absent')->count();
            $late = $group->where('status', 'late')->count();
            
            return [
                'week' => 'Tuần ' . $group->first()->created_at->format('W'),
                'attendance_rate' => $total > 0 ? round(($present / $total) * 100, 2) : 0,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
            ];
        })->values();

        // Dự báo tiến bộ (nếu có ít nhất 3 điểm dữ liệu)
        $prediction = 'stable';
        if ($weeklyDataWithTrend->count() >= 3) {
            $recentTrends = $weeklyDataWithTrend->slice(-3)->pluck('trend');
            if ($recentTrends->filter(fn($t) => $t === 'up')->count() >= 2) {
                $prediction = 'up';
            } elseif ($recentTrends->filter(fn($t) => $t === 'down')->count() >= 2) {
                $prediction = 'down';
            }
        }

        return response()->json([
            'student' => [
                'id' => $student->id,
                'full_name' => $student->full_name,
            ],
            'grade_progress' => $weeklyDataWithTrend,
            'attendance_progress' => $weeklyAttendance,
            'overall_prediction' => $prediction,
            'summary' => [
                'total_grades_60days' => $grades->count(),
                'total_attendance_60days' => $attendances->count(),
            ],
        ]);
    }

    /**
     * API: Lấy tóm tắt toàn diện về học viên
     */
    public function getComprehensiveSummary(Request $request)
    {
        $studentId = $request->query('student_id');
        $classId = $request->query('class_id');
        
        if (!$studentId) {
            return response()->json(['error' => 'student_id required'], 400);
        }

        $student = Student::find($studentId);
        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        // Lấy dữ liệu từ cache hoặc tính toán lại
        $cacheKey = "student_report_{$studentId}_" . ($classId ?? 'all') . "_" . date('Y-m-d');
        
        $summary = Cache::remember($cacheKey, 3600, function () use ($student, $classId) {
            $gradesQuery = Grade::where('student_id', $student->id);
            if ($classId) {
                $gradesQuery->where('class_id', $classId);
            }
            $grades = $gradesQuery->get();
            
            $attendancesQuery = Attendance::where('student_id', $student->id);
            if ($classId) {
                $attendancesQuery->where('class_id', $classId);
            }
            $attendances = $attendancesQuery->get();

            // Tính toán điểm
            $avgGrade = $grades->count() > 0 ? round($grades->avg('score'), 2) : 0;
            $gradeCount = $grades->count();
            $highGradeCount = $grades->where('score', '>=', 8)->count();

            // Tính toán chuyên cần
            $attendanceRate = 0;
            if ($attendances->count() > 0) {
                $presentCount = $attendances->where('status', 'present')->count();
                $attendanceRate = round(($presentCount / $attendances->count()) * 100, 2);
            }

            // Dự báo
            $trend = $this->calculateStudentTrend($student->id, $classId);
            $recommendation = $this->generateRecommendation($avgGrade, $attendanceRate);

            return [
                'student_id' => $student->id,
                'student_name' => $student->full_name,
                'parent_name' => $student->parent_name,
                'parent_phone' => $student->parent_phone,
                'class_name' => $student->classroom?->name ?? 'N/A',
                'grades' => [
                    'count' => $gradeCount,
                    'average' => $avgGrade,
                    'high_grade_count' => $highGradeCount,
                    'percentage_good_grades' => $gradeCount > 0 ? round(($highGradeCount / $gradeCount) * 100, 2) : 0,
                ],
                'attendance' => [
                    'count' => $attendances->count(),
                    'rate' => $attendanceRate,
                    'present' => $attendances->where('status', 'present')->count(),
                    'absent' => $attendances->where('status', 'absent')->count(),
                    'late' => $attendances->where('status', 'late')->count(),
                ],
                'trend' => $trend,
                'recommendation' => $recommendation,
                'last_updated' => now()->format('d/m/Y H:i:s'),
            ];
        });

        return response()->json($summary);
    }

    /**
     * Tính toán xu hướng của học viên
     */
    private function calculateStudentTrend($studentId, $classId = null)
    {
        // Lấy dữ liệu 30 ngày gần nhất
        $gradesQuery = Grade::where('student_id', $studentId)
            ->where('created_at', '>=', now()->subDays(30));
        
        if ($classId) {
            $gradesQuery->where('class_id', $classId);
        }
        
        $recentGrades = $gradesQuery->orderBy('created_at')->get();

        if ($recentGrades->count() < 3) {
            return 'stable';
        }

        // Phân chia thành hai phần và so sánh
        $mid = intval($recentGrades->count() / 2);
        $firstHalf = $recentGrades->slice(0, $mid)->avg('score');
        $secondHalf = $recentGrades->slice($mid)->avg('score');

        $diff = $secondHalf - $firstHalf;
        if ($diff > 1) {
            return 'up';
        } elseif ($diff < -1) {
            return 'down';
        }
        return 'stable';
    }

    /**
     * Tạo lời khuyến cáo dựa trên hiệu suất
     */
    private function generateRecommendation($avgGrade, $attendanceRate)
    {
        $recommendations = [];

        if ($avgGrade < 5) {
            $recommendations[] = 'Điểm số rất thấp, cần can thiệp tức thì';
        } elseif ($avgGrade < 6.5) {
            $recommendations[] = 'Điểm số cần được cải thiện, hãy tăng cường ôn tập';
        } elseif ($avgGrade >= 8) {
            $recommendations[] = 'Học viên đang học tập tốt';
        }

        if ($attendanceRate < 70) {
            $recommendations[] = 'Chuyên cần cần được cải thiện, hãy tích cực tham gia các buổi học';
        } elseif ($attendanceRate >= 90) {
            $recommendations[] = 'Chuyên cần xuất sắc';
        }

        if (empty($recommendations)) {
            $recommendations[] = 'Tiếp tục duy trì hiệu suất hiện tại';
        }

        return $recommendations;
    }

    /**
     * API: Lấy báo cáo chi tiết cho xuất khẩu
     */
    public function getDetailedReport(Request $request)
    {
        $studentId = $request->query('student_id');
        $classId = $request->query('class_id');

        if (!$studentId) {
            return response()->json(['error' => 'student_id required'], 400);
        }

        $student = Student::find($studentId);
        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        // Tính toán dữ liệu chuyên cần
        $attendanceQuery = Attendance::where('student_id', $studentId);
        if ($classId) {
            $attendanceQuery->where('class_id', $classId);
        }
        $attendanceData = $attendanceQuery->with(['classroom', 'session'])->get();

        // Tính toán dữ liệu điểm
        $gradeQuery = Grade::where('student_id', $studentId);
        if ($classId) {
            $gradeQuery->where('class_id', $classId);
        }
        $gradeData = $gradeQuery->with(['teacher', 'classroom', 'schedule'])->get();

        return response()->json([
            'student' => [
                'id' => $student->id,
                'full_name' => $student->full_name,
                'parent_name' => $student->parent_name,
                'parent_phone' => $student->parent_phone,
                'class_name' => $student->classroom?->name ?? 'N/A',
            ],
            'report_date' => now()->format('d/m/Y'),
            'attendance_summary' => [
                'total_sessions' => $attendanceData->count(),
                'present' => $attendanceData->where('status', 'present')->count(),
                'absent' => $attendanceData->where('status', 'absent')->count(),
                'late' => $attendanceData->where('status', 'late')->count(),
                'excused' => $attendanceData->where('status', 'excused')->count(),
                'attendance_rate' => $attendanceData->count() > 0 
                    ? round(($attendanceData->where('status', 'present')->count() / $attendanceData->count()) * 100, 2) 
                    : 0,
            ],
            'grade_summary' => [
                'total_grades' => $gradeData->count(),
                'average_score' => $gradeData->count() > 0 ? round($gradeData->avg('score'), 2) : 0,
                'highest_score' => $gradeData->count() > 0 ? $gradeData->max('score') : 0,
                'lowest_score' => $gradeData->count() > 0 ? $gradeData->min('score') : 0,
                'excellent' => $gradeData->where('score', '>', 9)->count(),
                'good' => $gradeData->whereBetween('score', [8, 9])->count(),
                'fair' => $gradeData->whereBetween('score', [6.5, 7.9])->count(),
                'average' => $gradeData->whereBetween('score', [5, 6.4])->count(),
                'poor' => $gradeData->where('score', '<', 5)->count(),
            ],
            'attendance_details' => $attendanceData->map(function ($att) {
                return [
                    'date' => $att->created_at->format('d/m/Y H:i'),
                    'status' => $att->status,
                    'classroom' => $att->classroom?->name ?? 'N/A',
                    'notes' => $att->notes,
                ];
            })->toArray(),
            'grade_details' => $gradeData->map(function ($grade) {
                return [
                    'date' => $grade->created_at->format('d/m/Y'),
                    'score' => $grade->score,
                    'teacher' => $grade->teacher?->full_name ?? 'N/A',
                    'classroom' => $grade->classroom?->name ?? 'N/A',
                    'notes' => $grade->notes,
                ];
            })->toArray(),
        ]);
    }

    /**
     * API: Lấy danh sách học viên với thống kê tóm tắt theo lớp
     */
    public function getClassStudentsSummary(Request $request)
    {
        $classId = $request->query('class_id');

        if (!$classId) {
            return response()->json(['error' => 'class_id required'], 400);
        }

        $classroom = Classroom::find($classId);
        if (!$classroom) {
            return response()->json(['error' => 'Class not found'], 404);
        }

        $students = $classroom->students()->get();
        
        $studentsSummary = $students->map(function ($student) {
            $grades = Grade::where('student_id', $student->id)->get();
            $attendances = Attendance::where('student_id', $student->id)->get();

            $avgGrade = $grades->count() > 0 ? round($grades->avg('score'), 2) : 0;
            $attendanceRate = $attendances->count() > 0 
                ? round(($attendances->where('status', 'present')->count() / $attendances->count()) * 100, 2)
                : 0;

            return [
                'id' => $student->id,
                'name' => $student->full_name,
                'average_grade' => $avgGrade,
                'attendance_rate' => $attendanceRate,
                'grade_count' => $grades->count(),
                'attendance_count' => $attendances->count(),
                'status' => $this->getStudentStatus($avgGrade, $attendanceRate),
            ];
        });

        return response()->json([
            'class_id' => $classId,
            'class_name' => $classroom->name,
            'total_students' => $studentsSummary->count(),
            'students' => $studentsSummary,
            'class_statistics' => [
                'average_grade' => round($studentsSummary->avg('average_grade'), 2),
                'average_attendance_rate' => round($studentsSummary->avg('attendance_rate'), 2),
            ],
        ]);
    }

    /**
     * Xác định trạng thái của học viên dựa trên hiệu suất
     */
    private function getStudentStatus($avgGrade, $attendanceRate)
    {
        if ($avgGrade >= 8 && $attendanceRate >= 90) {
            return 'Xuất sắc';
        } elseif ($avgGrade >= 7 && $attendanceRate >= 80) {
            return 'Tốt';
        } elseif ($avgGrade >= 5 && $attendanceRate >= 70) {
            return 'Bình thường';
        } else {
            return 'Cần hỗ trợ';
        }
    }
}
