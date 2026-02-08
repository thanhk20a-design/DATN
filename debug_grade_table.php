<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Grade;
use Illuminate\Support\Facades\DB;

echo "=== KIỂM TRA GRADE TABLE CẤU TRÚC VÀ DỮ LIỆU ===\n\n";

// 1. Lấy cấu trúc table
echo "1. CẤU TRÚC GRADES TABLE:\n";
$columns = DB::select("SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'grades'");
foreach ($columns as $col) {
    echo "   - {$col->COLUMN_NAME}: {$col->DATA_TYPE} (Nullable: {$col->IS_NULLABLE})\n";
}

// 2. Raw query toàn bộ dữ liệu
echo "\n2. TOÀN BỘ DỮ LIỆU GRADES (RAW SQL):\n";
$grades = DB::table('grades')->get();
echo "Kết quả:\n";
print_r($grades);

// 3. Kiểm tra relationships
echo "\n3. KIỂM TRA VỚI ELOQUENT:\n";
$gradeModels = Grade::all();
foreach ($gradeModels as $grade) {
    echo "Grade ID: {$grade->id}\n";
    echo "  - teacher_id: " . ($grade->teacher_id ?? 'NULL') . "\n";
    echo "  - student_id: " . ($grade->student_id ?? 'NULL') . "\n";
    echo "  - class_id: " . ($grade->class_id ?? 'NULL') . "\n";
    echo "  - score: {$grade->score}\n";
    echo "  - Teacher name: " . ($grade->teacher?->name ?? 'NULL') . "\n";
    echo "  - Student name: " . ($grade->student?->name ?? 'NULL') . "\n";
    echo "  - Class name: " . ($grade->classroom?->name ?? 'NULL') . "\n";
    echo "\n";
}

// 4. Kiểm tra class_teacher
echo "\n4. KIỂM TRA CLASS_TEACHER:\n";
$classTeachers = DB::table('class_teacher')->get();
echo "Kết quả:\n";
print_r($classTeachers);

// 5. Kiểm tra teachers
echo "\n5. KIỂM TRA TEACHERS:\n";
$teachers = DB::table('teachers')->get();
echo "Kết quả:\n";
print_r($teachers);

// 6. Test select grade with join
echo "\n6. TEST SELECT GRADE WITH JOIN:\n";
$result = DB::table('grades')
    ->leftJoin('teachers', 'grades.teacher_id', '=', 'teachers.id')
    ->leftJoin('students', 'grades.student_id', '=', 'students.id')
    ->leftJoin('classrooms', 'grades.class_id', '=', 'classrooms.id')
    ->select('grades.id', 'grades.score', 'grades.teacher_id', 'grades.student_id', 'grades.class_id',
             'teachers.name as teacher_name', 'students.name as student_name', 'classrooms.name as class_name')
    ->get();
echo "Kết quả:\n";
print_r($result);

echo "\n=== DONE ===\n";
