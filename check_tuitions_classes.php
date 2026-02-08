<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Analyzing Tuition IDs 5, 13, 17 ===\n";

$tuitions = [5, 13, 17];
foreach ($tuitions as $id) {
    $t = \DB::table('tuitions')->find($id);
    if ($t) {
        $student = \App\Models\Student::find($t->student_id);
        echo "\nTuition ID {$id}:\n";
        echo "  Student: {$student->full_name} (ID: {$t->student_id})\n";
        echo "  Amount: " . number_format($t->amount, 0, ',', '.') . " VNĐ\n";
        echo "  Status: {$t->status}\n";
        echo "  Created: {$t->created_at}\n";
    }
}

echo "\n=== All Classes with Tuition Fees ===\n";
$classes = \DB::table('classes')->select('id', 'name', 'tuition_fee')->get();
foreach ($classes as $c) {
    echo "Class {$c->id}: {$c->name} - " . number_format($c->tuition_fee ?? 0, 0, ',', '.') . " VNĐ\n";
}

echo "\n=== Checking if these amounts match any class tuition ===\n";
echo "550,000 matches: ";
$found = $classes->where('tuition_fee', 550000)->first();
echo $found ? "{$found->name} (ID: {$found->id})" : "NO CLASS FOUND";
echo "\n";

echo "500,000 matches: ";
$found = $classes->where('tuition_fee', 500000)->first();
echo $found ? "{$found->name} (ID: {$found->id})" : "NO CLASS FOUND";
echo "\n";

echo "60,000 matches: ";
$found = $classes->where('tuition_fee', 60000)->first();
echo $found ? "{$found->name} (ID: {$found->id})" : "NO CLASS FOUND";
echo "\n";
?>
