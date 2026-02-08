<?php
require 'vendor/autoload.php';

use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\User;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Lấy tất cả giáo viên
$teachers = Teacher::with('classes')->get();

echo "========== KIỂM TRA LỊCH DẠY CỦA GIÁO VIÊN ==========\n\n";

foreach ($teachers as $teacher) {
    $user = User::find($teacher->user_id);
    echo "GIÁO VIÊN: {$teacher->full_name} (ID: {$teacher->id}, User: " . ($user ? $user->username : 'N/A') . ")\n";
    
    // Lớp được assign
    $classCount = $teacher->classes()->count();
    echo "  Số lớp được assign: $classCount\n";
    
    if ($classCount > 0) {
        echo "  Danh sách lớp:\n";
        $totalSchedules = 0;
        foreach ($teacher->classes as $class) {
            // Kiểm tra schedules của lớp
            $scheduleCount = \App\Models\Schedule::where('class_id', $class->id)->count();
            $totalSchedules += $scheduleCount;
            echo "    - {$class->name} (ID: {$class->id}) - Lịch: $scheduleCount buổi\n";
        }
        echo "  Tổng schedules: $totalSchedules buổi\n";
    } else {
        echo "  ⚠️  Không có lớp nào được assign!\n";
    }
    
    echo "\n";
}
