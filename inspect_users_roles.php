<?php
require 'vendor/autoload.php';

use App\Models\Classroom;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

echo "========== CHI TIẾT LỚP 20 ==========\n\n";

$class = Classroom::find(20);

echo "ID: {$class->id}\n";
echo "Name: {$class->name}\n";
echo "Subject: {$class->subject_id}\n";
echo "Teacher: {$class->teacher_id}\n";
echo "Start Date: " . ($class->start_date ? $class->start_date : 'NULL') . "\n";
echo "End Date: " . ($class->end_date ? $class->end_date : 'NULL') . "\n";
echo "Number of Sessions: " . ($class->number_of_sessions ? $class->number_of_sessions : 'NULL') . "\n";
echo "Start Time: {$class->start_time}\n";
echo "End Time: {$class->end_time}\n";
echo "Status: {$class->status}\n";

echo "\nSchedules: " . $class->schedules()->count() . " buổi\n";

echo "\n✓ Lớp này OK - có đủ thông tin để tạo schedules\n";
