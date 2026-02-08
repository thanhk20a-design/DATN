<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Grade;

class TeachingScheduleController extends Controller
{
    /**
     * Hiển thị lịch dạy của giáo viên
     */
    public function index()
    {
        $activePage = 'teaching-schedule';
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            return redirect()->route('dashboard');
        }

        // Lấy lịch dạy của giáo viên từ các lớp mà giáo viên dạy
        $classes = $teacher->classes()->select('classes.id')->pluck('classes.id');
        
        // Lấy tất cả lịch học (sắp xếp theo ngày)
        $schedules = Schedule::whereIn('class_id', $classes)
            ->with(['classroom', 'classroom.subject'])
            ->orderBy('schedule_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(15);

        return view('teaching-schedule.index', compact('activePage', 'schedules', 'teacher'));
    }

    /**
     * Hiển thị chi tiết buổi học để điểm danh và nhập điểm
     */
    public function show($scheduleId)
    {
        $activePage = 'teaching-schedule';
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        $schedule = Schedule::with(['classroom', 'classroom.subject'])
            ->findOrFail($scheduleId);

        // Kiểm tra xem giáo viên có dạy lớp này không
        if (!$teacher->classes()->where('classes.id', $schedule->class_id)->exists()) {
            abort(403, 'Unauthorized');
        }

        // Lấy danh sách học viên trong lớp (bao gồm cả từ pivot table)
        $primaryStudents = $schedule->classroom->students()->get();
        $pivotStudents = $schedule->classroom->studentsPivot()->get();
        $students = $primaryStudents->merge($pivotStudents)->unique('id');

        // Lấy thông tin điểm danh của từng học viên trong buổi học này
        $attendances = Attendance::where('schedule_id', $scheduleId)
            ->with('student')
            ->get()
            ->keyBy('student_id');

        // Lấy thông tin điểm của từng học viên
        $grades = Grade::where('schedule_id', $scheduleId)
            ->with('student')
            ->get()
            ->keyBy('student_id');

        // Lấy bản ghi điểm danh đã lưu
        $attendanceRecords = Attendance::where('schedule_id', $scheduleId)
            ->with('student')
            ->get();

        // Lấy bảng điểm đã lưu
        $gradeRecords = Grade::where('schedule_id', $scheduleId)
            ->with('student')
            ->get();

        return view('teaching-schedule.show', compact(
            'activePage',
            'schedule',
            'students',
            'attendances',
            'grades',
            'attendanceRecords',
            'gradeRecords',
            'teacher'
        ));
    }

    /**
     * Lưu điểm danh
     */
    public function saveAttendance(Request $request, $scheduleId)
    {
        \Log::info('saveAttendance called', ['schedule_id' => $scheduleId, 'user' => Auth::id()]);
        
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            \Log::error('Teacher not found for user', ['user_id' => Auth::id()]);
            return response()->json(['error' => 'Teacher not found'], 403);
        }

        $schedule = Schedule::findOrFail($scheduleId);

        // Kiểm tra xem giáo viên có dạy lớp này không
        if (!$teacher->classes()->where('classes.id', $schedule->class_id)->exists()) {
            \Log::warning('Teacher not authorized for this class', ['teacher_id' => $teacher->id, 'class_id' => $schedule->class_id]);
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'attendances' => 'required|array|min:1',
            'attendances.*.student_id' => 'required|integer|exists:students,id',
            'attendances.*.status' => 'required|in:present,absent,late,excused',
            'attendances.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            \DB::beginTransaction();
            
            $savedCount = 0;
            foreach ($validated['attendances'] as $attendance) {
                $record = Attendance::updateOrCreate(
                    [
                        'schedule_id' => $scheduleId,
                        'student_id' => $attendance['student_id'],
                    ],
                    [
                        'class_id' => $schedule->class_id,
                        'status' => $attendance['status'],
                        'notes' => $attendance['notes'] ?? null,
                        'recorded_by' => $user->id,
                    ]
                );
                $savedCount++;
                
                \Log::debug('Attendance record saved', [
                    'attendance_id' => $record->id,
                    'student_id' => $attendance['student_id'],
                    'schedule_id' => $scheduleId,
                    'status' => $attendance['status'],
                ]);
            }
            
            \DB::commit();
            
            \Log::info('Attendance saved successfully', [
                'schedule_id' => $scheduleId,
                'count' => $savedCount,
                'user_id' => $user->id,
                'class_id' => $schedule->class_id,
            ]);
            
            return response()->json([
                'success' => "Điểm danh được lưu thành công! ({$savedCount} bản ghi)",
                'count' => $savedCount,
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error saving attendance', [
                'schedule_id' => $scheduleId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Lỗi khi lưu dữ liệu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Lưu điểm
     */
    public function saveGrades(Request $request, $scheduleId)
    {
        \Log::info('saveGrades called', ['schedule_id' => $scheduleId, 'user' => Auth::id()]);
        
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            \Log::error('Teacher not found for user', ['user_id' => Auth::id()]);
            return response()->json(['error' => 'Teacher not found'], 403);
        }

        $schedule = Schedule::findOrFail($scheduleId);

        // Kiểm tra xem giáo viên có dạy lớp này không
        if (!$teacher->classes()->where('classes.id', $schedule->class_id)->exists()) {
            \Log::warning('Teacher not authorized for this class', ['teacher_id' => $teacher->id, 'class_id' => $schedule->class_id]);
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'grades' => 'required|array|min:1',
            'grades.*.student_id' => 'required|integer|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0|max:10',
            'grades.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            \DB::beginTransaction();
            
            $savedCount = 0;
            foreach ($validated['grades'] as $grade) {
                $record = Grade::updateOrCreate(
                    [
                        'schedule_id' => $scheduleId,
                        'student_id' => $grade['student_id'],
                    ],
                    [
                        'teacher_id' => $teacher->id,
                        'class_id' => $schedule->class_id,
                        'score' => $grade['score'],
                        'notes' => $grade['notes'] ?? null,
                    ]
                );
                $savedCount++;
                
                \Log::debug('Grade record saved', [
                    'grade_id' => $record->id,
                    'student_id' => $grade['student_id'],
                    'schedule_id' => $scheduleId,
                    'score' => $grade['score'],
                ]);
            }
            
            \DB::commit();
            
            \Log::info('Grades saved successfully', [
                'schedule_id' => $scheduleId,
                'count' => $savedCount,
                'user_id' => $user->id,
                'class_id' => $schedule->class_id,
            ]);
            
            return response()->json([
                'success' => "Điểm được lưu thành công! ({$savedCount} bản ghi)",
                'count' => $savedCount,
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error saving grades', [
                'schedule_id' => $scheduleId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Lỗi khi lưu dữ liệu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Lấy tất cả bản ghi điểm danh của buổi học
     */
    public function getAttendanceRecords($scheduleId)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        $schedule = Schedule::findOrFail($scheduleId);

        // Kiểm tra xem giáo viên có dạy lớp này không
        if (!$teacher->classes()->where('classes.id', $schedule->class_id)->exists()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $records = Attendance::where('schedule_id', $scheduleId)
            ->with('student')
            ->get()
            ->map(function ($record) {
                return [
                    'id' => $record->id,
                    'student_id' => $record->student_id,
                    'student_name' => $record->student->full_name ?? 'Unknown',
                    'status' => $record->status,
                    'notes' => $record->notes,
                    'recorded_at' => $record->created_at,
                ];
            });

        return response()->json([
            'schedule_id' => $scheduleId,
            'total' => $records->count(),
            'records' => $records,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
           ->header('Pragma', 'no-cache')
           ->header('Expires', '0');
    }

    /**
     * Lấy tất cả bản ghi điểm của buổi học
     */
    public function getGradeRecords($scheduleId)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        $schedule = Schedule::findOrFail($scheduleId);

        // Kiểm tra xem giáo viên có dạy lớp này không
        if (!$teacher->classes()->where('classes.id', $schedule->class_id)->exists()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $records = Grade::where('schedule_id', $scheduleId)
            ->with('student')
            ->get()
            ->map(function ($record) {
                return [
                    'id' => $record->id,
                    'student_id' => $record->student_id,
                    'student_name' => $record->student->full_name ?? 'Unknown',
                    'score' => $record->score,
                    'notes' => $record->notes,
                    'recorded_at' => $record->created_at,
                ];
            });

        return response()->json([
            'schedule_id' => $scheduleId,
            'total' => $records->count(),
            'records' => $records,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
           ->header('Pragma', 'no-cache')
           ->header('Expires', '0');
    }
}
