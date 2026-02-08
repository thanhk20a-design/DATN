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

$user = User::where('username', 'gv1')->first();
$teacher = Teacher::where('user_id', $user->id)->first();

$classes = $teacher->classes()->pluck('classes.id');

// Mô phỏng paginate(15) - trang 1
$schedules = Schedule::whereIn('class_id', $classes)
    ->with(['classroom', 'classroom.subject'])
    ->orderBy('schedule_date', 'asc')
    ->orderBy('start_time', 'asc')
    ->paginate(15); // Trang 1

echo "========== TRANG 1 CỦA LỊCH DẠY (PAGINATE 15) ==========\n\n";
echo "Tổng: {$schedules->total()} buổi\n";
echo "Trang 1: {$schedules->count()} buổi\n";
echo "Trang 2: " . max(0, $schedules->total() - 15) . " buổi\n\n";

// Group by class trên trang 1
$byClass = $schedules->groupBy('class_id');
echo "Lớp hiện thị trên TRANG 1:\n";
$classesOnPage1 = [];
foreach ($byClass as $classId => $items) {
    $class = $items->first()->classroom;
    echo "  - {$class->name} (ID: $classId): {$items->count()} buổi\n";
    $classesOnPage1[] = $class->name;
}

echo "\n⚠️  Người dùng chỉ thấy " . count($classesOnPage1) . " lớp trên trang 1 (không scroll/click trang 2)\n";
echo "Lớp bị ẩn: ";
$allClasses = $teacher->classes()->pluck('name');
$hiddenClasses = array_diff($allClasses->toArray(), $classesOnPage1);
echo implode(', ', $hiddenClasses) . "\n";
