<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "=== COMPARE QUERIES ===\n\n";

// Method 1: Tuition model - just unpaid
$q1 = Tuition::where('status', 'unpaid')->sum('amount');
echo "Method 1 (Tuition model - status='unpaid' only): " . number_format($q1, 0, ',', '.') . " VNĐ\n";

// Method 2: Tuition model - unpaid +overdue
$q2 = Tuition::whereIn('status', ['unpaid', 'overdue'])->sum('amount');
echo "Method 2 (Tuition model - status IN [unpaid, overdue]): " . number_format($q2, 0, ',', '.') . " VNĐ\n";

// Method 3: DB table - just unpaid  
$q3 = DB::table('tuitions')->where('status', 'unpaid')->sum('amount');
echo "Method 3 (DB::table - status='unpaid' only): " . number_format($q3, 0, ',', '.') . " VNĐ\n";

// Method 4: DB table - unpaid + overdue
$q4 = DB::table('tuitions')->whereIn('status', ['unpaid', 'overdue'])->sum('amount');
echo "Method 4 (DB::table - status IN [unpaid, overdue]): " . number_format($q4, 0, ',', '.') . " VNĐ\n";

// Method 5: Check all non-paid
$q5 = Tuition::where('status', '!=', 'paid')->sum('amount');
echo "Method 5 (Tuition model - status != 'paid'): " . number_format($q5, 0, ',', '.') . " VNĐ\n";

// List all unpaid
echo "\nAll tuitions with status != 'paid':\n";
$tuitions = Tuition::where('status', '!=', 'paid')->get();
foreach ($tuitions as $t) {
    echo "  ID {$t->id}: Class {$t->class_id}, Amount " . number_format($t->amount, 0, ',', '.') . ", Status: {$t->status}\n";
}
echo "Count: " . count($tuitions) . ", Sum: " . number_format($tuitions->sum('amount'), 0, ',', '.') . " VNĐ\n";
?>
