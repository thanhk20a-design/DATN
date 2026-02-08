<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== SỬA DỮ LIỆU GRADES ===\n\n";

// Cập nhật class_id từ 1 thành 18
$updated = DB::table('grades')
    ->where('class_id', 1)
    ->update(['class_id' => 18]);

echo "Đã cập nhật $updated grades từ class_id = 1 thành class_id = 18\n\n";

// Kiểm tra dữ liệu sau khi cập nhật
echo "=== KIỂM TRA SAU KHI CẬP NHẬT ===\n\n";

$grades = DB::table('grades')
    ->join('teachers', 'grades.teacher_id', '=', 'teachers.id')
    ->join('classes', 'grades.class_id', '=', 'classes.id')
    ->select('grades.id', 'grades.teacher_id', 'grades.class_id', 'grades.score', 'teachers.full_name as teacher_name', 'classes.name as class_name')
    ->get();

echo "Tổng số grades: " . count($grades) . "\n\n";
echo "Chi tiết grades sau cập nhật:\n";
foreach ($grades as $grade) {
    echo "  Grade ID: {$grade->id}, Teacher: {$grade->teacher_name} (ID: {$grade->teacher_id}), Class: {$grade->class_name} (ID: {$grade->class_id}), Score: {$grade->score}\n";
}

// Kiểm tra điểm TB
echo "\n=== KIỂM TRA ĐIỂM TRUNG BÌNH ===\n\n";

$avgByTeacher = DB::table('grades')
    ->join('teachers', 'grades.teacher_id', '=', 'teachers.id')
    ->select('grades.teacher_id', 'teachers.full_name', DB::raw('AVG(grades.score) as avg_grade'))
    ->groupBy('grades.teacher_id', 'teachers.full_name')
    ->get();

foreach ($avgByTeacher as $stat) {
    echo "Teacher: {$stat->full_name} (ID: {$stat->teacher_id}) - Điểm TB: " . number_format($stat->avg_grade, 2) . "\n";
}

// Kiểm tra điểm TB theo lớp
echo "\n=== KIỂM TRA ĐIỂM TRUNG BÌNH THEO LỚP ===\n\n";

$avgByClass = DB::table('grades')
    ->join('classes', 'grades.class_id', '=', 'classes.id')
    ->select('grades.class_id', 'classes.name', DB::raw('AVG(grades.score) as avg_grade'), DB::raw('COUNT(*) as grade_count'))
    ->groupBy('grades.class_id', 'classes.name')
    ->get();

foreach ($avgByClass as $stat) {
    echo "Class: {$stat->name} (ID: {$stat->class_id}) - Điểm TB: " . number_format($stat->avg_grade, 2) . " - Số grades: {$stat->grade_count}\n";
}

echo "\n=== DONE ===\n";
