<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Deleting Incorrect Tuitions ===\n";

// Soft delete the incorrect tuitions
\DB::table('tuitions')->where('id', 13)->update(['deleted_at' => \Carbon\Carbon::now()]);
\DB::table('tuitions')->where('id', 17)->update(['deleted_at' => \Carbon\Carbon::now()]);

echo "Deleted tuition ID 13 (550,000 VNĐ)\n";
echo "Deleted tuition ID 17 (500,000 VNĐ)\n";

echo "\nRemaining tuitions for Trần tú:\n";
$tuitions = \DB::table('tuitions')->where('student_id', 8)->whereNull('deleted_at')->get();
foreach ($tuitions as $t) {
    echo "  ID {$t->id}: " . number_format($t->amount, 0, ',', '.') . " VNĐ | Status: {$t->status}\n";
}

$total = $tuitions->sum('amount');
echo "\nTotal: " . number_format($total, 0, ',', '.') . " VNĐ\n";

echo "\n✓ Data synchronized successfully!\n";
?>
