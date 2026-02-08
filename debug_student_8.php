<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\Tuition;

$student = Student::find(8);
if ($student) {
    echo "=== Student: {$student->full_name} ===\n";
    echo "Primary Class ID: {$student->class_id}\n";
    
    // All tuitions including soft deleted
    $allTuitions = \DB::table('tuitions')->where('student_id', 8)->get();
    echo "\nAll tuitions (including soft-deleted):\n";
    foreach ($allTuitions as $t) {
        $deleted = $t->deleted_at ? '(SOFT DELETED)' : '(ACTIVE)';
        echo "  ID {$t->id}: " . number_format($t->amount, 0, ',', '.') . " VNĐ | Status: {$t->status} {$deleted}\n";
    }
    
    // Active tuitions only
    $activeTuitions = \DB::table('tuitions')->where('student_id', 8)->whereNull('deleted_at')->get();
    echo "\nActive tuitions (non-deleted):\n";
    foreach ($activeTuitions as $t) {
        echo "  ID {$t->id}: " . number_format($t->amount, 0, ',', '.') . " VNĐ | Status: {$t->status}\n";
    }
    
    $totalActive = $activeTuitions->sum('amount');
    echo "\nTotal Active: " . number_format($totalActive, 0, ',', '.') . " VNĐ\n";
    
    // Check classes and expected tuition
    echo "\n=== Classes and Expected Tuition ===\n";
    $classes = \App\Models\Classroom::where('id', $student->class_id)->get();
    $totalExpected = 0;
    
    foreach ($classes as $c) {
        $fee = $c->tuition_fee ?? 0;
        echo "Primary: {$c->name} (ID: {$c->id}) - Tuition: " . number_format($fee, 0, ',', '.') . " VNĐ\n";
        $totalExpected += $fee;
    }
    
    $pivotClasses = \DB::table('student_classroom')->where('student_id', 8)->get();
    foreach ($pivotClasses as $pc) {
        $cls = \App\Models\Classroom::find($pc->class_id);
        $fee = $cls->tuition_fee ?? 0;
        echo "Secondary: {$cls->name} (ID: {$cls->id}) - Tuition: " . number_format($fee, 0, ',', '.') . " VNĐ\n";
        $totalExpected += $fee;
    }
    
    echo "\nTotal Expected: " . number_format($totalExpected, 0, ',', '.') . " VNĐ\n";
    echo "Total Recorded: " . number_format($totalActive, 0, ',', '.') . " VNĐ\n";
    echo "Difference: " . number_format($totalActive - $totalExpected, 0, ',', '.') . " VNĐ\n";
}
?>
