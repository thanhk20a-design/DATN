<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\Classroom;
use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║           KIỂM TRA CHI TIẾT DỮ LIỆU STUDENTS & TUITIONS                   ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

// Get all active classes
$classes = Classroom::where('status', '!=', 'inactive')->get();

foreach ($classes as $class) {
    echo "╔══════════════════════════════════════════════════════════════════════════╗\n";
    echo "║ Lớp: {$class->name} (ID: {$class->id})\n";
    echo "║ Học phí/buổi: " . number_format($class->tuition_fee ?? 0, 0, ',', '.') . " | Số buổi: " . ($class->number_of_sessions ?? 0) . "\n";
    echo "╚══════════════════════════════════════════════════════════════════════════╝\n\n";

    // Primary students (class_id)
    $primaryStudents = DB::table('students')->where('class_id', $class->id)->get();
    echo "👥 STUDENTS (Primary - trong bảng students với class_id):\n";
    echo "   Count: " . count($primaryStudents) . "\n";
    if (count($primaryStudents) > 0) {
        foreach ($primaryStudents as $s) {
            echo "   - ID {$s->id}: {$s->full_name}\n";
        }
    }
    echo "\n";

    // Secondary students (pivot)
    $secondaryStudents = DB::table('student_classroom')
        ->join('students', 'student_classroom.student_id', '=', 'students.id')
        ->where('student_classroom.class_id', $class->id)
        ->select('students.*', 'student_classroom.class_id')
        ->get();
    
    echo "👥 STUDENTS (Secondary - trong pivot student_classroom):\n";
    echo "   Count: " . count($secondaryStudents) . "\n";
    if (count($secondaryStudents) > 0) {
        foreach ($secondaryStudents as $s) {
            echo "   - ID {$s->id}: {$s->full_name}\n";
        }
    }
    echo "\n";

    // Total unique students
    $allStudentIds = collect($primaryStudents)->pluck('id')
        ->merge(collect($secondaryStudents)->pluck('id'))
        ->unique();
    
    echo "✓ TOTAL UNIQUE STUDENTS: " . count($allStudentIds) . "\n\n";

    // Tuitions for this class
    $tuitions = DB::table('tuitions')
        ->where('class_id', $class->id)
        ->get();
    
    echo "💳 TUITIONS cho lớp này:\n";
    echo "   Count: " . count($tuitions) . "\n";
    
    $totalAmount = 0;
    $paidAmount = 0;
    $unpaidAmount = 0;
    
    foreach ($tuitions as $t) {
        $student = Student::find($t->student_id);
        $studentName = $student ? $student->full_name : "UNKNOWN (ID: {$t->student_id})";
        
        echo "   - Student: {$studentName} | Amount: " . number_format($t->amount, 0, ',', '.') 
            . " | Status: {$t->status}\n";
        
        $totalAmount += $t->amount;
        if ($t->status === 'paid') {
            $paidAmount += $t->amount;
        } else {
            $unpaidAmount += $t->amount;
        }
    }
    
    echo "\n   Tổng tuitions: " . number_format($totalAmount, 0, ',', '.') . " VNĐ\n";
    echo "   Đã thu: " . number_format($paidAmount, 0, ',', '.') . " VNĐ\n";
    echo "   Chưa thu: " . number_format($unpaidAmount, 0, ',', '.') . " VNĐ\n";
    
    // Expected calculation
    $expected = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0) * count($allStudentIds);
    echo "\n   Doanh thu dự kiến (tính từ students): " . number_format($expected, 0, ',', '.') . " VNĐ\n";
    
    // Compare
    if ($expected != 0 && $totalAmount != 0) {
        $diff = $totalAmount - $expected;
        echo "   ⚠ CHÊNH LỆCH: " . number_format($diff, 0, ',', '.') . " VNĐ\n";
    }
    
    echo "\n\n";
}

// Check for tuitions without valid classes
echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║           TUITIONS CÓ CLASS_ID KHÔNG TỒN TẠI                              ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$orphanedTuitions = DB::table('tuitions')
    ->leftJoin('classes', 'tuitions.class_id', '=', 'classes.id')
    ->whereNull('classes.id')
    ->select('tuitions.*')
    ->get();

if (count($orphanedTuitions) > 0) {
    echo count($orphanedTuitions) . " tuitions orphan found:\n\n";
    
    foreach ($orphanedTuitions as $t) {
        $student = Student::find($t->student_id);
        $studentName = $student ? $student->full_name : "UNKNOWN";
        
        echo "- Class ID: {$t->class_id} | Student: {$studentName} | Amount: " 
            . number_format($t->amount, 0, ',', '.') . " | Status: {$t->status}\n";
    }
} else {
    echo "✓ Không có tuitions orphan\n";
}
?>
