<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeViewController extends Controller
{
    public function index()
    {
        $activePage = 'grade-view';
        
        // Tìm student dựa trên user_id
        $userId = Auth::id();
        $student = Student::where('user_id', $userId)->first();

        // Nếu không tìm thấy student, chuyển hướng với thông báo lỗi
        if (!$student) {
            return redirect()->route('dashboard')->with('error', 'Bạn chưa được cấu hình là học viên.');
        }

        // Lấy tất cả lớp học của học viên
        $classIds = collect();
        if ($student->class_id) {
            $classIds->push($student->class_id);
        }
        $classIds = $classIds->merge($student->classrooms->pluck('id'))->unique();

        // Lấy thông tin lớp với số buổi học và điểm
        $classes = $student->classrooms()
            ->with(['subject', 'teacher', 'schedules' => function($query) {
                $query->orderBy('schedule_date', 'asc');
            }])
            ->get();

        if ($student->classroom) {
            $classes->prepend($student->classroom);
        }

        $classes = $classes->unique('id');

        // Lấy tất cả điểm của học viên
        $grades = Grade::where('student_id', $student->id)
            ->with(['schedule', 'classroom', 'student.user'])
            ->get();

        return view('grade-view.index', compact('activePage', 'student', 'classes', 'grades'));
    }

    /**
     * API: Lấy danh sách buổi học của một lớp
     */
    public function getClassSessions($classId)
    {
        $userId = Auth::id();
        $student = Student::where('user_id', $userId)->first();
        
        if (!$student) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Kiểm tra xem học viên có thuộc lớp này không
        if ($student->class_id != $classId && !$student->classrooms->pluck('id')->contains($classId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $schedules = Schedule::where('class_id', $classId)
            ->with(['classroom' => function($q) {
                $q->select('id', 'name', 'subject_id');
                $q->with(['subject' => function($sq) {
                    $sq->select('id', 'name');
                }]);
            }])
            ->orderBy('schedule_date', 'asc')
            ->get(['id', 'class_id', 'schedule_date', 'start_time', 'end_time', 'room']);

        return response()->json($schedules);
    }

    /**
     * API: Lấy điểm chi tiết của một buổi học
     */
    public function getSessionGrades($scheduleId)
    {
        $userId = Auth::id();
        $student = Student::where('user_id', $userId)->first();
        
        if (!$student) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Lấy schedule để kiểm tra
        $schedule = Schedule::findOrFail($scheduleId);

        // Lấy điểm của học viên trong buổi học này
        $grade = Grade::where('student_id', $student->id)
            ->where('schedule_id', $scheduleId)
            ->with(['schedule' => function($q) {
                $q->with(['classroom' => function($sq) {
                    $sq->select('id', 'name', 'subject_id');
                    $sq->with(['subject' => function($sqs) {
                        $sqs->select('id', 'name');
                    }]);
                }]);
            }, 'student.user'])
            ->first();

        if (!$grade) {
            return response()->json(['error' => 'No grades found'], 404);
        }

        return response()->json($grade);
    }
}
