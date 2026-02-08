<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\Classroom;
use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║       KIỂM TRA STUDENTS CÓ/KHÔNG CÓ TUITIONS                              ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$classes = Classroom::where('status', '!=', 'inactive')->get();
$totalGap = 0;

foreach ($classes as $class) {
    echo "🏫 Lớp: {$class->name} (ID: {$class->id})\n";
    
    // Get all unique students in this class (primary + secondary)
    $primaryStudentIds = DB::table('students')
        ->where('class_id', $class->id)
        ->pluck('id');
    
    $secondaryStudentIds = DB::table('student_classroom')
        ->where('class_id', $class->id)
        ->pluck('student_id');
    
    $allStudentIds = collect($primaryStudentIds)
        ->merge($secondaryStudentIds)
        ->unique();
    
    echo "  Total students: " . count($allStudentIds) . "\n";
    
    // Check which students have tuitions
    $tuitionStudentIds = DB::table('tuitions')
        ->where('class_id', $class->id)
        ->whereNull('deleted_at')  // Only non-deleted
        ->pluck('student_id')
        ->unique();
    
    echo "  Students with tuitions: " . count($tuitionStudentIds) . "\n";
    
    // Find students without tuitions
    $studentsWithoutTuitions = $allStudentIds->diff($tuitionStudentIds);
    
    if (count($studentsWithoutTuitions) > 0) {
        echo "  ⚠ Students WITHOUT tuitions: " . count($studentsWithoutTuitions) . "\n";
        foreach ($studentsWithoutTuitions as $studentId) {
            $student = Student::find($studentId);
            $expectedAmount = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0);
            echo "    - {$student->full_name} (ID: {$studentId}) - Missing: " 
                . number_format($expectedAmount, 0, ',', '.') . " VNĐ\n";
            $totalGap += $expectedAmount;
        }
    } else {
        echo "  ✓ Tất cả students đều có tuitions\n";
    }
    
    echo "\n";
}

echo "═══════════════════════════════════════════════════════════════════════════\n";
echo "📊 TÓNG CHÊNH LỆCH:\n";
echo "   Students không có tuition records: " . number_format($totalGap, 0, ',', '.') . " VNĐ\n\n";

// Option to create missing tuitions
if ($totalGap > 0) {
    echo "Tạo tuition cho những students còn thiếu? (Sẽ tạo unpaid status)\n\n";
    
    $createCount = 0;
    
    foreach ($classes as $class) {
        $primaryStudentIds = DB::table('students')
            ->where('class_id', $class->id)
            ->pluck('id');
        
        $secondaryStudentIds = DB::table('student_classroom')
            ->where('class_id', $class->id)
            ->pluck('student_id');
        
        $allStudentIds = collect($primaryStudentIds)
            ->merge($secondaryStudentIds)
            ->unique();
        
        $tuitionStudentIds = DB::table('tuitions')
            ->where('class_id', $class->id)
            ->whereNull('deleted_at')
            ->pluck('student_id')
            ->unique();
        
        $studentsWithoutTuitions = $allStudentIds->diff($tuitionStudentIds);
        
        foreach ($studentsWithoutTuitions as $studentId) {
            $tuitionAmount = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0);
            
            Tuition::create([
                'student_id' => $studentId,
                'class_id' => $class->id,
                'amount' => $tuitionAmount,
                'status' => 'unpaid',
            ]);
            
            $createCount++;
        }
    }
    
    echo "✓ Đã tạo {$createCount} tuitions mới\n";
}

echo "\n";
?>
