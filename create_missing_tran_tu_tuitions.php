<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Creating Missing Tuitions for Trần tú ===\n\n";

$studentId = 8;
$classesData = [
    18 => 50000,  // Hoá 12-1
    20 => 55000,  // 10A
];

foreach ($classesData as $classId => $amount) {
    $class = \App\Models\Classroom::find($classId);
    
    // Check if tuition already exists
    $existing = \DB::table('tuitions')
        ->where('student_id', $studentId)
        ->whereIn('id', \DB::table('tuitions')
            ->join('student_classroom', function($join) use ($studentId, $classId) {
                $join->whereRaw('1=0'); // We're not using this for now
            })
            ->orWhereRaw('1=0')
            ->pluck('tuitions.id'))
        ->first();
    
    // Simpler check: look at all tuitions and see if we have one matching
    $allTuitions = \DB::table('tuitions')->where('student_id', $studentId)->whereNull('deleted_at')->get();
    
    $hasAmount = false;
    foreach ($allTuitions as $t) {
        if ($t->amount == $amount) {
            $hasAmount = true;
            break;
        }
    }
    
    if (!$hasAmount) {
        \App\Models\Tuition::create([
            'student_id' => $studentId,
            'amount' => $amount,
            'status' => 'unpaid',
            'notes' => "Auto-created for class: {$class->name}"
        ]);
        
        echo "✓ Created tuition: {$class->name} - " . number_format($amount, 0, ',', '.') . " VNĐ\n";
    } else {
        echo "✓ Tuition already exists: {$class->name} - " . number_format($amount, 0, ',', '.') . " VNĐ\n";
    }
}

echo "\n=== Final Tuitions for Trần tú ===\n";
$tuitions = \DB::table('tuitions')->where('student_id', $studentId)->whereNull('deleted_at')->get();
$total = 0;
foreach ($tuitions as $t) {
    echo "  ID {$t->id}: " . number_format($t->amount, 0, ',', '.') . " VNĐ | Status: {$t->status}\n";
    $total += $t->amount;
}

echo "\nTotal Expected: " . number_format($total, 0, ',', '.') . " VNĐ\n";
echo "Total Paid: 0 VNĐ\n";
echo "Total Unpaid: " . number_format($total, 0, ',', '.') . " VNĐ\n";

echo "\n✓ Data synchronized!\n";
?>
