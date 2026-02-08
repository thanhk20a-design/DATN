<?php
require 'vendor/autoload.php';

use App\Models\Teacher;
use App\Models\User;
use App\Models\Schedule;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Mô phỏng gv1 login
$user = User::where('username', 'gv1')->first();
echo "========== KIỂM TRA LỊCH DẠY CỦA GV1 ==========\n\n";

if (!$user) {
    echo "❌ User gv1 không tồn tại\n";
    exit;
}

$teacher = Teacher::where('user_id', $user->id)->first();
if (!$teacher) {
    echo "❌ Teacher không tồn tại cho user gv1\n";
    exit;
}

echo "✓ Teacher: {$teacher->full_name} (ID: {$teacher->id})\n";

// Lấy lớp của giáo viên
$classes = $teacher->classes()->pluck('classes.id');
echo "✓ Lớp của giáo viên: " . implode(', ', $classes->toArray()) . "\n";

// Lấy schedules như trong controller
$schedules = Schedule::whereIn('class_id', $classes)
    ->with(['classroom', 'classroom.subject'])
    ->orderBy('schedule_date', 'asc')
    ->orderBy('start_time', 'asc')
    ->get(); // Dùng get() thay vì paginate(15)

echo "\n✓ Tổng schedules: {$schedules->count()} buổi\n";
echo "✓ Nếu paginate(15): sẽ hiển thị 15 buổi trên trang 1, 15 buổi trên trang 2\n\n";

// Breakdown theo lớp
$byClass = $schedules->groupBy('class_id');
echo "Breakdown theo lớp:\n";
foreach ($byClass as $classId => $items) {
    $class = $items->first()->classroom;
    echo "  - {$class->name} (ID: $classId): {$items->count()} buổi\n";
    
    // Hiển thị các buổi đầu tiên
    echo "    Buổi đầu tiên:\n";
    foreach ($items->take(3) as $sch) {
        echo "      • {$sch->schedule_date->format('d/m')} {$sch->start_time} - {$sch->end_time}\n";
    }
}
