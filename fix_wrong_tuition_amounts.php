<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║             KIỂM TRA TUITIONS CÓ AMOUNT KHÔNG ĐÚNG                        ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$classes = Classroom::where('status', '!=', 'inactive')->get();

foreach ($classes as $class) {
    $expectedAmount = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0);
    
    // Get tuitions for this class
    $tuitions = Tuition::where('class_id', $class->id)->get();
    
    $wrongTuitions = $tuitions->filter(function($t) use ($expectedAmount) {
        return $t->amount != $expectedAmount && $expectedAmount > 0;
    });
    
    if (count($wrongTuitions) > 0) {
        echo "🏫 Lớp: {$class->name} (Expected amount: " . number_format($expectedAmount, 0, ',', '.') . " VNĐ)\n";
        
        foreach ($wrongTuitions as $t) {
            $student = $t->student;
            echo "   ⚠ {$student->full_name}: " . number_format($t->amount, 0, ',', '.') 
                . " VNĐ (sai, cập nhật lại)\n";
            
            // Update to correct amount
            $t->update(['amount' => $expectedAmount]);
        }
        
        echo "\n";
    }
}

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                    KIỂM TRA LẠI AFTER UPDATE                              ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$expectedTotal = 0;
$actualTotal = 0;

foreach ($classes as $class) {
    $expectedAmount = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0);
    $studentCount = DB::table('students')
        ->where('class_id', $class->id)
        ->count();
    
    $secondaryCount = DB::table('student_classroom')
        ->where('class_id', $class->id)
        ->count();
    
    $totalStudents = collect(DB::table('students')
        ->where('class_id', $class->id)
        ->pluck('id'))
        ->merge(DB::table('student_classroom')
            ->where('class_id', $class->id)
            ->pluck('student_id'))
        ->unique()
        ->count();
    
    $classExpected = $expectedAmount * $totalStudents;
    $classActual = Tuition::where('class_id', $class->id)->sum('amount');
    
    $expectedTotal += $classExpected;
    $actualTotal += $classActual;
    
    echo "📚 {$class->name}:\n";
    echo "   Expected: " . number_format($classExpected, 0, ',', '.') . " VNĐ\n";
    echo "   Actual:   " . number_format($classActual, 0, ',', '.') . " VNĐ\n";
    
    if ($classExpected == $classActual) {
        echo "   ✓ Match!\n";
    } else {
        echo "   ⚠ Chênh lệch: " . number_format($classExpected - $classActual, 0, ',', '.') . " VNĐ\n";
    }
    
    echo "\n";
}

echo "═══════════════════════════════════════════════════════════════════════════\n";
echo "TÓNG CỘNG:\n";
echo "Expected: " . number_format($expectedTotal, 0, ',', '.') . " VNĐ\n";
echo "Actual:   " . number_format($actualTotal, 0, ',', '.') . " VNĐ\n";

if ($expectedTotal == $actualTotal) {
    echo "✓ HOÀN TOÀN NHẤT QUÁN!\n";
} else {
    echo "Chênh lệch: " . number_format($expectedTotal - $actualTotal, 0, ',', '.') . " VNĐ\n";
}
?>
