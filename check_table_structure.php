<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== KIỂM TRA TOÀN BỘ TABLES ===\n\n";

$tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()");
echo "Các bảng có trong database:\n";
foreach ($tables as $table) {
    echo "  - " . $table->TABLE_NAME . "\n";
}

// Kiểm tra các bảng quan trọng
echo "\n=== KIỂM TRA CLASSROOMS ===\n";
$classrooms = DB::table('classrooms')->get();
echo "Số lượng classrooms: " . count($classrooms) . "\n";
if (count($classrooms) > 0) {
    echo "Chi tiết classrooms:\n";
    foreach ($classrooms as $cls) {
        echo "  - ID: {$cls->id}, Name: {$cls->name}\n";
    }
}

echo "\n=== KIỂM TRA STUDENTS ===\n";
$students = DB::table('students')->get();
echo "Số lượng students: " . count($students) . "\n";
if (count($students) > 0) {
    echo "Chi tiết students:\n";
    foreach ($students as $stu) {
        echo "  - ID: {$stu->id}, Name: {$stu->name}\n";
    }
}

// Kiểm tra class_id nào tồn tại trong grades
echo "\n=== KIỂM TRA CLASS IDS CÓ TRONG GRADES ===\n";
$gradeClassIds = DB::table('grades')->distinct()->pluck('class_id');
echo "Class IDs trong grades: " . $gradeClassIds->implode(', ') . "\n";

// Kiểm tra class_id nào tồn tại trong classrooms
echo "\n=== KIỂM TRA CLASS IDS CÓ TRONG CLASSROOMS ===\n";
$classroomIds = DB::table('classrooms')->pluck('id');
echo "Class IDs trong classrooms: " . $classroomIds->implode(', ') . "\n";

// Kiểm tra có classroom nào trong grades không
echo "\n=== KIỂM TRA XEM GRADES CÓ CLASS NÀO TỒN TẠI TRONG CLASSROOMS KHÔNG ===\n";
$existingClasses = DB::table('grades')
    ->whereIn('class_id', $classroomIds)
    ->distinct()
    ->pluck('class_id');
echo "Class IDs trong grades mà tồn tại trong classrooms: " . ($existingClasses->count() > 0 ? $existingClasses->implode(', ') : 'KHÔNG CÓ') . "\n";

echo "\n=== DONE ===\n";
