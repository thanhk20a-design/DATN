<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== KIỂM TRA DỮ LIỆU CLASSES ===\n\n";

$classes = DB::table('classes')->get();
echo "Tổng số classes: " . count($classes) . "\n\n";
echo "Chi tiết classes:\n";
foreach ($classes as $cls) {
    echo "  ID: {$cls->id}, Name: {$cls->name}, Subject: {$cls->subject_id}\n";
}

echo "\n=== KIỂM TRA DỮ LIỆU CLASS_TEACHER ===\n\n";

$classTeachers = DB::table('class_teacher')->get();
echo "Tổng số class_teacher: " . count($classTeachers) . "\n\n";
echo "Chi tiết class_teacher:\n";
foreach ($classTeachers as $ct) {
    echo "  Teacher ID: {$ct->teacher_id}, Class ID: {$ct->class_id}\n";
}

// Kiểm tra xem grades nằm ở lớp nào
echo "\n=== KIỂM TRA GRADES DETAILS ===\n\n";

$grades = DB::table('grades')
    ->join('teachers', 'grades.teacher_id', '=', 'teachers.id')
    ->join('students', 'grades.student_id', '=', 'students.id')
    ->select('grades.id', 'grades.teacher_id', 'grades.class_id', 'grades.score', 'teachers.full_name as teacher_name', 'students.name as student_name')
    ->get();

echo "Tổng số grades: " . count($grades) . "\n\n";
echo "Chi tiết grades:\n";
foreach ($grades as $grade) {
    echo "  Grade ID: {$grade->id}, Teacher: {$grade->teacher_name} (ID: {$grade->teacher_id}), Class ID: {$grade->class_id}, Score: {$grade->score}, Student: {$grade->student_name}\n";
}

// Kiểm tra xem Teacher 1 có được gán lớp nào không
echo "\n=== KIỂM TRA TEACHER 1 ĐƯỢC GÁN LỚP NÀO ===\n\n";

$teacher1Classes = DB::table('class_teacher')
    ->where('teacher_id', 1)
    ->join('classes', 'class_teacher.class_id', '=', 'classes.id')
    ->select('class_teacher.class_id', 'classes.name')
    ->get();

echo "Teacher 1 được gán dạy " . count($teacher1Classes) . " lớp:\n";
foreach ($teacher1Classes as $cls) {
    echo "  - Class ID: {$cls->class_id}, Name: {$cls->name}\n";
}

// Kiểm tra xem có class_id nào trong grades rằng không tồn tại trong classes table
echo "\n=== KIỂM TRA CLASS_IDS TRONG GRADES ===\n\n";

$gradeClassIds = DB::table('grades')->distinct()->pluck('class_id');
echo "Class IDs trong grades: " . $gradeClassIds->implode(', ') . "\n";

$classIds = DB::table('classes')->pluck('id');
echo "Class IDs trong classes table: " . $classIds->implode(', ') . "\n";

// Kiểm tra xem có grades nào với class_id không tồn tại trong classes
echo "\n=== KIỂM TRA GRADES CÓ CLASS_ID KHÔNG TỒN TẠI ===\n\n";
$invalidClassGrades = DB::table('grades')
    ->whereNotIn('class_id', $classIds)
    ->get();

if ($invalidClassGrades->count() > 0) {
    echo "⚠️  CÓ " . $invalidClassGrades->count() . " GRADES CÓ CLASS_ID KHÔNG TỒN TẠI:\n";
    foreach ($invalidClassGrades as $grade) {
        echo "  - Grade ID: {$grade->id}, Class ID: {$grade->class_id}, Teacher ID: {$grade->teacher_id}\n";
    }
} else {
    echo "✅ Tất cả class_ids trong grades đều tồn tại trong classes\n";
}

// Kiểm tra xem class_id 1 có tồn tại trong classes không
echo "\n=== KIỂM NGOÀI RIÊNG CLASS_ID 1 ===\n\n";
$class1 = DB::table('classes')->where('id', 1)->first();
if ($class1) {
    echo "✅ Class ID 1 tồn tại: {$class1->name}\n";
} else {
    echo "❌ Class ID 1 KHÔNG TỒN TẠI!\n";
}

echo "\n=== DONE ===\n";
