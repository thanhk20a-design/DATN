<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== KIỂM TRA STUDENTS TABLE COLUMNS ===\n\n";

$columns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'students'");
echo "Columns trong students table:\n";
foreach ($columns as $col) {
    echo "  - " . $col->COLUMN_NAME . "\n";
}

echo "\n=== KIỂM TRA GRADES DETAILS (FIXED) ===\n\n";

// Kiểm tra cấu trúc teachers
echo "Columns trong teachers table:\n";
$teacherColumns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'teachers'");
foreach ($teacherColumns as $col) {
    echo "  - " . $col->COLUMN_NAME . "\n";
}

echo "\n=== GRADES DETAILS ===\n\n";

$grades = DB::table('grades')
    ->leftJoin('teachers', 'grades.teacher_id', '=', 'teachers.id')
    ->leftJoin('students', 'grades.student_id', '=', 'students.id')
    ->select('grades.id', 'grades.teacher_id', 'grades.class_id', 'grades.score', 'teachers.full_name as teacher_name')
    ->get();

echo "Tổng số grades: " . count($grades) . "\n\n";
echo "Chi tiết grades:\n";
foreach ($grades as $grade) {
    echo "  Grade ID: {$grade->id}, Teacher: {$grade->teacher_name} (ID: {$grade->teacher_id}), Class ID: {$grade->class_id}, Score: {$grade->score}\n";
}

// Kiểm tra xem có class_id nào trong grades rằng không tồn tại trong classes table
echo "\n=== KIỂM TRA CLASS_IDS TRONG GRADES ===\n\n";

$gradeClassIds = DB::table('grades')->distinct()->pluck('class_id')->toArray();
echo "Class IDs trong grades: " . implode(', ', $gradeClassIds) . "\n";

$classIds = DB::table('classes')->pluck('id')->toArray();
echo "Class IDs trong classes table: " . implode(', ', $classIds) . "\n";

// Kiểm tra xem có grades nào với class_id không tồn tại trong classes
echo "\n=== KẾT LUẬN ===\n\n";

$missingClasses = array_diff($gradeClassIds, $classIds);
if (count($missingClasses) > 0) {
    echo "❌ VẤNĐỀ: Có grades với class_id không tồn tại trong classes table:\n";
    echo "   Class IDs bị mất: " . implode(', ', $missingClasses) . "\n";
    echo "\n   Điều này là nguyên nhân tại sao chi tiết lớp không hiển thị được!\n";
} else {
    echo "✅ Tất cả class_ids trong grades đều tồn tại trong classes\n";
}

echo "\n=== DONE ===\n";
