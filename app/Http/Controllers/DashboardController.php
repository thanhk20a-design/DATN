<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\Grade;
use App\Models\Tuition;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Admin dashboard - Hiển thị thông tin thực từ database
        if ($user && $user->role === 'admin') {
            // Đếm người dùng theo vai trò
            $totalUsers = User::count();
            $adminUsers = User::where('role', 'admin')->count();
            $teacherUsers = User::where('role', 'giao_vien')->count();
            $studentUsers = User::where('role', 'hoc_vien')->count();
            
            // Thống kê cơ bản
            $totalStudents = Student::count();
            $totalTeachers = Teacher::count();
            $totalClasses = Classroom::count();
            $totalGrades = Grade::count();
            
            // Thống kê học phí
            $totalTuitions = Tuition::count();
            $paidTuitions = Tuition::where('status', 'paid')->count();
            $unpaidTuitions = Tuition::where('status', 'unpaid')->count();
            $pendingTuitions = Tuition::where('status', 'pending')->count();
            
            // Tính toán tỷ lệ
            $paidPercentage = $totalTuitions > 0 ? round(($paidTuitions / $totalTuitions) * 100, 2) : 0;
            $unpaidPercentage = $totalTuitions > 0 ? round(($unpaidTuitions / $totalTuitions) * 100, 2) : 0;
            
            return view('dashboard', compact(
                'totalUsers',
                'adminUsers',
                'teacherUsers',
                'studentUsers',
                'totalStudents',
                'totalTeachers',
                'totalClasses',
                'totalGrades',
                'totalTuitions',
                'paidTuitions',
                'unpaidTuitions',
                'pendingTuitions',
                'paidPercentage',
                'unpaidPercentage'
            ));
        }
        
        // Nếu là học sinh, hiển thị danh sách lớp học của học sinh
        if ($user && $user->role === 'hoc_vien') {
            $student = Student::where('user_id', $user->id)->first();
            
            if ($student) {
                // Lấy tất cả lớp học: cả lớp chính (class_id) + lớp phụ (pivot table)
                $classIds = [];
                
                // Lớp chính
                if ($student->class_id) {
                    $classIds[] = $student->class_id;
                }
                
                // Các lớp phụ từ pivot
                $additionalClassIds = $student->classrooms()->pluck('classes.id')->toArray();
                $classIds = array_merge($classIds, $additionalClassIds);
                
                // Loại bỏ trùng lặp
                $classIds = array_unique($classIds);
                
                // Lấy thông tin lớp
                $classrooms = Classroom::whereIn('id', $classIds)
                    ->with('subject', 'teachers')
                    ->orderBy('name')
                    ->get();
                
                return view('student-dashboard', compact('classrooms', 'student'));
            }
        }
        
        // Nếu là giáo viên
        if ($user && $user->role === 'giao_vien') {
            $teacher = Teacher::where('user_id', $user->id)->first();
            $today = \Carbon\Carbon::now();
            
            if ($teacher) {
                // Lấy các lớp của giáo viên
                $classIds = $teacher->classes()->pluck('classes.id')->toArray();
                
                // Lấy lịch dạy hôm nay
                $todaySchedules = Schedule::with('classroom')
                    ->whereIn('class_id', $classIds)
                    ->whereDate('schedule_date', $today)
                    ->orderBy('start_time')
                    ->get();
                
                // Lấy tổng số lớp
                $totalClasses = count($classIds);
                
                // Lấy tổng số lịch học
                $totalSchedules = Schedule::whereIn('class_id', $classIds)->count();
                
                return view('teacher-dashboard', compact(
                    'teacher', 
                    'todaySchedules', 
                    'totalClasses',
                    'totalSchedules',
                    'today'
                ));
            }
        }
        
        // Fallback
        return view('dashboard');
    }
}
