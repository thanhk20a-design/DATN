<?php
require 'vendor/autoload.php';

use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Schedule;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

echo "========== KIỂM TRA LỚP 20 ==========\n\n";

$class20 = Classroom::find(20);

if (!$class20) {
    echo "❌ Lớp ID 20 không tồn tại!\n";
    exit;
}

echo "✓ Lớp: {$class20->name}\n";
echo "✓ Giáo viên dạy:\n";

$teachers = $class20->teachers()->get();
foreach ($teachers as $t) {
    echo "  - {$t->full_name}\n";
}

$schedules = Schedule::where('class_id', 20)->count();
echo "✓ Schedules: $schedules buổi\n";

if ($schedules == 0) {
    echo "\n⚠️  VẤN ĐỀ: Lớp 20 không có schedules!\n";
    echo "Các buổi học chưa được tạo cho lớp này\n";
    echo "\nCần tạo schedules cho lớp 20\n";
}
