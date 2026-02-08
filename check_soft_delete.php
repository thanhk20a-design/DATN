<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "=== CHECK SOFT DELETED TUITIONS ===\n\n";

// Check if Tuition table has deleted_at column
$columns = DB::getSchemaBuilder()->getColumnListing('tuitions');
echo "Columns in tuitions table:\n";
foreach ($columns as $col) {
    echo "  - $col\n";
}

echo "\n";

// Check soft deleted
$softDeleted = DB::table('tuitions')->whereNotNull('deleted_at')->get();
echo "Tuitions với deleted_at NOT NULL: " . count($softDeleted) . "\n";

$deleted = Tuition::where('status', 'unpaid')->withTrashed()->get();
echo "Tuitions unpaid (including trashed): " . count($deleted) . "\n";

// Check with whereNull deleted_at
$active = Tuition::whereIn('status', ['unpaid', 'overdue'])->whereNull('deleted_at')->sum('amount');
$activeAll = Tuition::whereIn('status', ['unpaid', 'overdue'])->sum('amount');

echo "\nTuitions unpaid (whereIn [unpaid, overdue]):\n";
echo "  With whereNull('deleted_at'): " . number_format($active, 0, ',', '.') . " VNĐ\n";
echo "  Without whereNull('deleted_at'): " . number_format($activeAll, 0, ',', '.') . " VNĐ\n";

if ($active != $activeAll) {
    echo "\n  ⚠ Chênh lệch: " . number_format($activeAll - $active, 0, ',', '.') . " VNĐ\n";
}
?>
