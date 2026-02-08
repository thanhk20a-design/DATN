<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebugController;
use App\Http\Controllers\GradeEntryController;
use App\Http\Controllers\GradeViewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RevenueReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentReportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherReportController;
use App\Http\Controllers\TeachingAssignmentController;
use App\Http\Controllers\TeachingScheduleController;
use App\Http\Controllers\TuitionFeeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────
// ROUTE CÔNG KHAI
// ──────────────────────────────────────────────
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Debug route
Route::get('/debug/tuitions', [DebugController::class, 'checkTuitions']);

// ──────────────────────────────────────────────
// ROUTE YÊU CẦU ĐĂNG NHẬP
// ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Route chung (mọi role đã đăng nhập)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:admin')->group(function () {
        Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
        Route::get('/schedule/events', [ScheduleController::class, 'events'])->name('schedule.events');
        Route::get('/schedule/calendar', [ScheduleController::class, 'calendarView'])->name('schedule.calendar');
    });

    Route::middleware('role:hoc_vien')->group(function () {
        Route::get('/my-schedule', [ScheduleController::class, 'mySchedule'])->name('schedule.my-schedule');
        Route::get('/calendar', [ScheduleController::class, 'calendarView'])->name('calendar');
    });

    // Chỉ admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::get('/revenue-report', [RevenueReportController::class, 'index'])->name('revenue-report');
        Route::get('/api/revenue-report/chart-data', [RevenueReportController::class, 'getChartData'])->name('api.revenue-report.chart-data');
        Route::get('/api/revenue-report/export-excel', [RevenueReportController::class, 'exportExcel'])->name('api.revenue-report.export-excel');
        Route::get('/api/revenue-report/export-pdf', [RevenueReportController::class, 'exportPdf'])->name('api.revenue-report.export-pdf');
        Route::get('/student-report', [StudentReportController::class, 'index'])->name('student-report');
        Route::get('/api/student-report/students-by-class', [StudentReportController::class, 'getStudentsByClass'])->name('api.student-report.students-by-class');
        Route::get('/api/student-report/attendance', [StudentReportController::class, 'getAttendanceReport'])->name('api.student-report.attendance');
        Route::get('/api/student-report/grades', [StudentReportController::class, 'getGradeReport'])->name('api.student-report.grades');
        Route::get('/api/student-report/progress', [StudentReportController::class, 'getProgressChart'])->name('api.student-report.progress');
        Route::get('/api/student-report/comprehensive-summary', [StudentReportController::class, 'getComprehensiveSummary'])->name('api.student-report.comprehensive-summary');
        Route::get('/api/student-report/detailed-report', [StudentReportController::class, 'getDetailedReport'])->name('api.student-report.detailed-report');
        Route::get('/api/student-report/class-summary', [StudentReportController::class, 'getClassStudentsSummary'])->name('api.student-report.class-summary');
        
        Route::get('/teacher-report', [TeacherReportController::class, 'index'])->name('teacher-report');
        Route::get('/attendance-report', [AttendanceReportController::class, 'index'])->name('attendance-report');
        
        // Teacher Report APIs
        Route::get('/api/teacher-report/data', [TeacherReportController::class, 'getReportData'])->name('api.teacher-report.data');
        Route::get('/api/teacher-report/statistics', [TeacherReportController::class, 'getStatistics'])->name('api.teacher-report.statistics');
        Route::get('/api/teacher-report/{teacher}', [TeacherReportController::class, 'getTeacherDetail'])->name('api.teacher-report.detail');
        Route::get('/api/teacher-report/{teacher}/class/{classroom}', [TeacherReportController::class, 'getTeacherClassDetail'])->name('api.teacher-report.class-detail');
        
        Route::resource('students', StudentController::class);
        Route::resource('teachers', TeacherController::class);
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
        Route::get('/class', [ClassController::class, 'index'])->name('class');
        Route::resource('lop-hoc', ClassController::class)->only(['store', 'update', 'destroy']);
        // API routes cho lấy danh sách học viên và giáo viên
        Route::get('/api/students', [ClassController::class, 'getStudents'])->name('api.students');
        Route::get('/api/teachers', [ClassController::class, 'getTeachers'])->name('api.teachers');
        Route::get('/api/class/{classroom}/students', [ClassController::class, 'getClassStudents'])->name('api.class.students');
        Route::get('/api/class/{classroom}', [ClassController::class, 'getClassDetail'])->name('api.class.detail');
        Route::get('/api/class/{classroom}/teachers', [ClassController::class, 'getClassTeachers'])->name('api.class.teachers');
        // API routes cho kiểm tra xung đột giờ học
        Route::get('/api/class/check-student-conflict', [ClassController::class, 'checkStudentConflict'])->name('api.class.check-student-conflict');
        Route::get('/api/class/check-classroom-conflict', [ClassController::class, 'checkClassroomConflict'])->name('api.class.check-classroom-conflict');
        Route::get('/subject', [SubjectController::class, 'index'])->name('subject');
        Route::resource('mon-hoc', SubjectController::class)->only(['store', 'update', 'destroy']);
        Route::get('/teaching-assignment', [TeachingAssignmentController::class, 'index'])->name('teaching-assignment');
    });

    // Giáo viên + admin (allowed: teaching schedule, attendance, grade entry)
    Route::middleware('role:giao_vien|admin')->group(function () {
        Route::get('/teaching-schedule', [TeachingScheduleController::class, 'index'])->name('teaching-schedule');
        Route::get('/teaching-schedule/{schedule}', [TeachingScheduleController::class, 'show'])->name('teaching-schedule.show');
        Route::post('/teaching-schedule/{schedule}/attendance', [TeachingScheduleController::class, 'saveAttendance'])->name('teaching-schedule.attendance');
        Route::post('/teaching-schedule/{schedule}/grades', [TeachingScheduleController::class, 'saveGrades'])->name('teaching-schedule.grades');
        Route::get('/teaching-schedule/{schedule}/attendance/records', [TeachingScheduleController::class, 'getAttendanceRecords'])->name('teaching-schedule.attendance-records');
        Route::get('/teaching-schedule/{schedule}/grades/records', [TeachingScheduleController::class, 'getGradeRecords'])->name('teaching-schedule.grade-records');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
        Route::get('/grade-entry', [GradeEntryController::class, 'index'])->name('grade-entry');
    });

    // Học viên + admin
    Route::middleware('role:hoc_vien|admin')->group(function () {
        Route::get('/student', [StudentController::class, 'index'])->name('student');
        Route::get('/grade-view', [GradeViewController::class, 'index'])->name('grade-view');
        Route::get('/api/grade-view/class/{classId}/sessions', [GradeViewController::class, 'getClassSessions'])->name('api.grade-view.sessions');
        Route::get('/api/grade-view/schedule/{scheduleId}/grades', [GradeViewController::class, 'getSessionGrades'])->name('api.grade-view.grades');
        Route::get('/tuition-fee', [TuitionFeeController::class, 'index'])->name('tuition-fee');
        Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
        Route::post('/payment', [PaymentController::class, 'store'])->name('tuition.store');
        Route::get('/payment-history', [PaymentHistoryController::class, 'index'])->name('payment-history');
    });
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/admin', [UserController::class, 'index'])->name('admin');
        Route::resource('users', UserController::class)->only(['store', 'update', 'destroy']);
        Route::post('/admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });

    // Test routes
    Route::get('/test-push', function () {
        return view('test-push');
    });

    Route::get('/test-push-simple', function () {
        return view('test-push-simple');
    });

    // Test pivot table attachment
    Route::get('/test-pivot', function () {
        return view('test-pivot');
    });

    Route::get('/api/test-student-8', function () {
        $student = \App\Models\Student::with(['classroom', 'classrooms'])->find(8);
        return response()->json([
            'primary_class_id' => $student->class_id,
            'pivot_classes' => $student->classrooms->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->toArray(),
            'total_classes' => ($student->class_id ? 1 : 0) + $student->classrooms->count(),
        ]);
    });

    Route::get('/api/test-profile-page', function () {
        $student = \App\Models\Student::with(['classroom', 'classrooms'])->find(8);
        $classes = collect();
        if ($student->class_id) {
            $classes->push($student->classroom);
        }
        $classes = $classes->merge($student->classrooms)->unique('id');
        return response()->json([
            'classes_count' => $classes->count(),
            'classes' => $classes->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->values()->toArray(),
        ]);
    });

    Route::get('/api/test-schedule-page', function () {
        $student = \App\Models\Student::with('classrooms')->find(8);
        $classIds = collect();
        if ($student->class_id) {
            $classIds->push($student->class_id);
        }
        $classIds = $classIds->merge($student->classrooms->pluck('id'))->unique()->values();
        $schedules = \App\Models\Schedule::whereIn('class_id', $classIds->toArray())->get();
        return response()->json([
            'class_ids' => $classIds->toArray(),
            'schedules_count' => $schedules->count(),
        ]);
    });

    Route::get('/api/test-tuition-page', function () {
        $student = \App\Models\Student::with('classrooms')->find(8);
        $classIds = collect();
        if ($student->class_id) {
            $classIds->push($student->class_id);
        }
        $classIds = $classIds->merge($student->classrooms->pluck('id'))->unique()->values();
        $tuitions = \App\Models\Tuition::where('student_id', 8)
            ->whereIn('class_id', $classIds->toArray())
            ->get();
        return response()->json([
            'tuitions_count' => $tuitions->count(),
            'tuitions' => $tuitions->map(fn($t) => ['class_id' => $t->class_id, 'amount' => $t->amount, 'status' => $t->status])->toArray(),
        ]);
    });

});
