<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherReportController extends Controller
{
    public function index()
    {
        $activePage = 'teacher-report';
        
        // Lấy tất cả giáo viên
        $allTeachers = Teacher::with('classes')->get();
        
        // Giáo viên đã được gán lớp
        $assignedTeachers = Teacher::whereHas('classes')
            ->with('classes')
            ->get()
            ->map(function ($teacher) {
                $teacher->avgGrade = $this->getTeacherAverageGrade($teacher->id);
                $teacher->classCount = $teacher->classes->count();
                $teacher->totalStudents = $this->getTotalStudents($teacher->id);
                return $teacher;
            });
        
        // Giáo viên chưa được gán lớp
        $unassignedTeachers = Teacher::whereDoesntHave('classes')
            ->get();
        
        return view('teacher-report.index', compact(
            'activePage',
            'assignedTeachers',
            'unassignedTeachers',
            'allTeachers'
        ));
    }
    
    /**
     * Lấy chi tiết báo cáo của một giáo viên
     */
    public function getTeacherDetail($teacherId)
    {
        try {
            $teacher = Teacher::with('classes.students', 'classes.subject')
                ->findOrFail($teacherId);
            
            $teacher->avgGrade = $this->getTeacherAverageGrade($teacher->id);
            $teacher->classCount = $teacher->classes->count();
            $teacher->totalStudents = $this->getTotalStudents($teacher->id);
            
            // Lấy chi tiết điểm từng lớp
            $teacher->classesDetail = $teacher->classes->map(function ($class) use ($teacher) {
                $classGrades = Grade::where('class_id', $class->id)
                    ->where('teacher_id', $teacher->id)
                    ->get();
                
                $class->avgGrade = $classGrades->avg('score');
                $class->studentCount = $class->students->count();
                $class->gradeCount = $classGrades->count();
                
                return $class;
            });
            
            return response()->json([
                'success' => true,
                'data' => $teacher
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi tải dữ liệu: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Lấy dữ liệu báo cáo
     */
    public function getReportData(Request $request)
    {
        $teachers = Teacher::with('classes')->get();
        
        $teachers = $teachers->map(function ($teacher) {
            $teacher->avgGrade = $this->getTeacherAverageGrade($teacher->id);
            $teacher->classCount = $teacher->classes->count();
            $teacher->totalStudents = $this->getTotalStudents($teacher->id);
            return $teacher;
        });
        
        return response()->json([
            'success' => true,
            'data' => $teachers
        ]);
    }
    
    /**
     * API: Lấy dữ liệu thống kê
     */
    public function getStatistics(Request $request)
    {
        $totalTeachers = Teacher::count();
        $assignedTeachers = Teacher::whereHas('classes')->count();
        $unassignedTeachers = Teacher::whereDoesntHave('classes')->count();
        
        // Thống kê theo trình độ
        $qualificationStats = Teacher::groupBy('qualification')
            ->selectRaw('qualification, COUNT(*) as count')
            ->get();
        
        // Thống kê điểm trung bình
        $gradeStats = Grade::selectRaw('teacher_id, AVG(score) as avg_grade')
            ->groupBy('teacher_id')
            ->get();
        
        $avgGradeOverall = $gradeStats->avg('avg_grade');
        
        // Top teachers by average grade
        $topTeachers = Teacher::with('classes')
            ->get()
            ->map(function ($teacher) {
                $teacher->avgGrade = $this->getTeacherAverageGrade($teacher->id);
                return $teacher;
            })
            ->sortByDesc('avgGrade')
            ->take(5);
        
        return response()->json([
            'success' => true,
            'data' => [
                'totalTeachers' => $totalTeachers,
                'assignedTeachers' => $assignedTeachers,
                'unassignedTeachers' => $unassignedTeachers,
                'qualificationStats' => $qualificationStats,
                'avgGradeOverall' => round($avgGradeOverall, 2),
                'topTeachers' => $topTeachers
            ]
        ]);
    }
    
    /**
     * API: Lấy dữ liệu một lớp của giáo viên
     */
    public function getTeacherClassDetail($teacherId, $classId)
    {
        try {
            $class = Classroom::findOrFail($classId);
            
            // Kiểm tra xem giáo viên có dạy lớp này không
            if (!$class->teachers()->where('teacher_id', $teacherId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Giáo viên không dạy lớp này'
                ], 404);
            }
            
            // Lấy dữ liệu lớp
            $class->load('students', 'subject');
            
            // Lấy điểm của lớp
            $grades = Grade::where('class_id', $classId)
                ->where('teacher_id', $teacherId)
                ->with('student.user')
                ->get();
            
            $class->avgGrade = $grades->avg('score');
            $class->studentCount = $class->students->count();
            $class->gradeDistribution = $this->getGradeDistribution($grades);
            $class->grades = $grades;
            
            return response()->json([
                'success' => true,
                'data' => $class
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi tải dữ liệu: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Tính điểm trung bình của giáo viên từ TRUNG BÌNH CỦA CÁC LỚP
     * 
     * ✅ CÁCH TÍNH: TB của TB các lớp
     * (TB lớp 1 + TB lớp 2 + ... + TB lớp N) / N
     * 
     * VÍ DỤ:
     *   - Lớp A: 1 điểm = 9 → TB lớp A = 9.0
     *   - Lớp B: 9 điểm = 5 → TB lớp B = 5.0
     *   - Kết quả: (9 + 5) / 2 = 7.0 ✅ ĐÚNG
     */
    private function getTeacherAverageGrade($teacherId)
    {
        // Lấy tất cả các lớp của giáo viên
        $teacher = Teacher::findOrFail($teacherId);
        $classes = $teacher->classes()->get();
        
        if ($classes->isEmpty()) {
            return 0;
        }
        
        // Tính TB điểm cho mỗi lớp
        $classAverages = [];
        foreach ($classes as $class) {
            $avgScore = Grade::where('class_id', $class->id)
                ->where('teacher_id', $teacherId)
                ->avg('score');
            
            if (!is_null($avgScore)) {
                $classAverages[] = $avgScore;
            }
        }
        
        // Nếu không có điểm nào, trả về 0
        if (empty($classAverages)) {
            return 0;
        }
        
        // Tính TB của các TB lớp
        $averageOfAverages = array_sum($classAverages) / count($classAverages);
        
        return $averageOfAverages;
    }
    
    /**
     * Lấy tổng số học viên KHÔNG TRÙNG của giáo viên
     * 
     * ✅ FIX: Dùng distinct() đúng cách (không có argument)
     *    để loại bỏ sinh viên trùng khi ở nhiều lớp
     */
    private function getTotalStudents($teacherId)
    {
        return DB::table('students')
            ->join('student_classroom', 'students.id', '=', 'student_classroom.student_id')
            ->join('class_teacher', 'student_classroom.class_id', '=', 'class_teacher.class_id')
            ->where('class_teacher.teacher_id', $teacherId)
            ->select('students.id')  // Chỉ select id để distinct
            ->distinct()  // Generic distinct (không có argument)
            ->count();
    }
    
    /**
     * Lấy phân phối điểm
     */
    private function getGradeDistribution($grades)
    {
        return [
            'xuat_sac' => $grades->where('score', '>', 9)->count(),
            'gioi' => $grades->where('score', '>=', 8)->where('score', '<=', 9)->count(),
            'kha' => $grades->where('score', '>=', 6.5)->where('score', '<', 8)->count(),
            'trung_binh' => $grades->where('score', '>=', 5)->where('score', '<', 6.5)->count(),
            'yeu' => $grades->where('score', '<', 5)->count(),
        ];
    }
}
