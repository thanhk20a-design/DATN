<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$service = app(\App\Services\RevenueCalculationService::class);

echo "=== Checking Revenue Totals Consistency ===\n\n";

// Total revenue
$totalExpected = $service->calculateTotalExpectedRevenue();
$collectedTotal = $service->calculateCollectedRevenue();
$unpaidTotal = $service->calculateUnpaidRevenue();

echo "1. Total Revenue (from tuitions table):\n";
echo "   Total Expected: " . number_format($totalExpected, 0, ',', '.') . " VNĐ\n";
echo "   Total Collected: " . number_format($collectedTotal, 0, ',', '.') . " VNĐ\n";
echo "   Total Unpaid: " . number_format($unpaidTotal, 0, ',', '.') . " VNĐ\n";
echo "   Verify: " . number_format($collectedTotal + $unpaidTotal, 0, ',', '.') . " = " . number_format($totalExpected, 0, ',', '.') . " ? " . ($collectedTotal + $unpaidTotal == $totalExpected ? "✓" : "✗") . "\n";

// Revenue by class
$revenueByClass = $service->getRevenueByClass();
$sumClassCollected = 0;
$sumClassUnpaid = 0;
$sumClassTotal = 0;

echo "\n2. Summary by Class (grouped):\n";
foreach ($revenueByClass as $class) {
    $sumClassCollected += $class->collected_amount;
    $sumClassUnpaid += $class->unpaid_amount;
    $sumClassTotal += $class->total_amount;
    echo "   {$class->classroom_name}: {$class->student_count} students\n";
    echo "      - Collected: " . number_format($class->collected_amount, 0, ',', '.') . " VNĐ\n";
    echo "      - Unpaid: " . number_format($class->unpaid_amount, 0, ',', '.') . " VNĐ\n";
    echo "      - Total: " . number_format($class->total_amount, 0, ',', '.') . " VNĐ\n";
}

echo "\n   Sum of all classes:\n";
echo "   Total Collected: " . number_format($sumClassCollected, 0, ',', '.') . " VNĐ\n";
echo "   Total Unpaid: " . number_format($sumClassUnpaid, 0, ',', '.') . " VNĐ\n";
echo "   Total: " . number_format($sumClassTotal, 0, ',', '.') . " VNĐ\n";

echo "\n3. Comparison (Total vs. Class Sum):\n";
echo "   Total Expected: " . number_format($totalExpected, 0, ',', '.') . " VNĐ\n";
echo "   Class Sum: " . number_format($sumClassTotal, 0, ',', '.') . " VNĐ\n";
echo "   Difference: " . number_format($totalExpected - $sumClassTotal, 0, ',', '.') . " VNĐ\n";
echo "   Match? " . ($totalExpected == $sumClassTotal ? "✓" : "✗") . "\n";

// Revenue by teacher
$revenueByTeacher = $service->getRevenueByTeacher();
$sumTeacherCollected = 0;
$sumTeacherUnpaid = 0;
$sumTeacherTotal = 0;

echo "\n4. Summary by Teacher (grouped):\n";
foreach ($revenueByTeacher as $teacher) {
    $sumTeacherCollected += $teacher->collected_amount;
    $sumTeacherUnpaid += $teacher->unpaid_amount;
    $sumTeacherTotal += $teacher->total_amount;
    echo "   {$teacher->teacher_name}: {$teacher->class_count} classes, {$teacher->student_count} students\n";
    echo "      - Collected: " . number_format($teacher->collected_amount, 0, ',', '.') . " VNĐ\n";
    echo "      - Unpaid: " . number_format($teacher->unpaid_amount, 0, ',', '.') . " VNĐ\n";
    echo "      - Total: " . number_format($teacher->total_amount, 0, ',', '.') . " VNĐ\n";
}

echo "\n   Sum of all teachers:\n";
echo "   Total Collected: " . number_format($sumTeacherCollected, 0, ',', '.') . " VNĐ\n";
echo "   Total Unpaid: " . number_format($sumTeacherUnpaid, 0, ',', '.') . " VNĐ\n";
echo "   Total: " . number_format($sumTeacherTotal, 0, ',', '.') . " VNĐ\n";

echo "\n5. Comparison (Total vs. Teacher Sum):\n";
echo "   Total Expected: " . number_format($totalExpected, 0, ',', '.') . " VNĐ\n";
echo "   Teacher Sum: " . number_format($sumTeacherTotal, 0, ',', '.') . " VNĐ\n";
echo "   Difference: " . number_format($totalExpected - $sumTeacherTotal, 0, ',', '.') . " VNĐ\n";
echo "   Match? " . ($totalExpected == $sumTeacherTotal ? "✓" : "✗") . "\n";

// Check if there are students with no classes
echo "\n6. Checking for orphaned students (students with no classes):\n";
$orphanedStudents = \DB::table('students')
    ->leftJoin('student_classroom', 'students.id', '=', 'student_classroom.student_id')
    ->whereNull('students.class_id')
    ->whereNull('student_classroom.student_id')
    ->distinct('students.id')
    ->select('students.id', 'students.full_name')
    ->get();

if ($orphanedStudents->count() > 0) {
    echo "   WARNING: Found " . $orphanedStudents->count() . " students with no class assignment!\n";
    foreach ($orphanedStudents as $s) {
        $tuitions = \DB::table('tuitions')->where('student_id', $s->id)->whereNull('deleted_at')->sum('amount');
        echo "   - {$s->full_name} (ID: {$s->id}): " . number_format($tuitions, 0, ',', '.') . " VNĐ\n";
    }
} else {
    echo "   ✓ All students have class assignments\n";
}
?>
