<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "=== CLEAN UP SOFT DELETED TUITIONS ===\n\n";

// Find soft-deleted
$softDeleted = Tuition::onlyTrashed()->get();
echo "Soft-deleted tuitions: " . count($softDeleted) . "\n";

foreach ($softDeleted as $t) {
    echo "  - ID {$t->id}: Class {$t->class_id}, Amount " . number_format($t->amount, 0, ',', '.') 
        . " VNĐ, Status: {$t->status}, Deleted at: {$t->deleted_at}\n";
}

// Permanent delete
if (count($softDeleted) > 0) {
    $deletedCount = Tuition::onlyTrashed()->forceDelete();
    echo "\n✓ Permanent delete {$deletedCount} tuitions\n";
} else {
    echo "\n✓ Không có soft-deleted tuitions\n";
}

echo "\nKiểm tra lại:\n";
$total = Tuition::count();
$totalAmount = Tuition::sum('amount');
$paid = Tuition::where('status', 'paid')->sum('amount');
$unpaid = Tuition::where('status', '!=', 'paid')->sum('amount');

echo "Total tuitions: {$total}\n";
echo "Total amount: " . number_format($totalAmount, 0, ',', '.') . " VNĐ\n";
echo "Paid: " . number_format($paid, 0, ',', '.') . " VNĐ\n";
echo "Unpaid: " . number_format($unpaid, 0, ',', '.') . " VNĐ\n";
echo "Sum: " . number_format($paid + $unpaid, 0, ',', '.') . " VNĐ\n";
?>
