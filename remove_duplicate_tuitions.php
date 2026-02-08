<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                  XÓA TUITIONS DUPLICATE                                   ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

// Get all tuitions grouped by (student_id, class_id)
$allTuitions = Tuition::all()->groupBy(function($item) {
    return $item->student_id . '_' . $item->class_id;
});

$duplicateCount = 0;
$deletedAmount = 0;

foreach ($allTuitions as $key => $tuitions) {
    if (count($tuitions) > 1) {
        // Multiple tuitions for same student+class
        echo "⚠ Student {$tuitions->first()->student_id} in Class {$tuitions->first()->class_id}:\n";
        echo "  Found " . count($tuitions) . " tuitions\n";
        
        // Keep the first one (or the one with 'paid' status)
        $paidTuition = $tuitions->firstWhere('status', 'paid');
        $keepTuition = $paidTuition ?? $tuitions->first();
        
        foreach ($tuitions as $t) {
            if ($t->id != $keepTuition->id) {
                echo "  - Xóa ID {$t->id}: " . number_format($t->amount, 0, ',', '.') . " VNĐ ({$t->status})\n";
                $deletedAmount += $t->amount;
                $t->delete();
                $duplicateCount++;
            } else {
                echo "  - Giữ ID {$t->id}: " . number_format($t->amount, 0, ',', '.') . " VNĐ ({$t->status})\n";
            }
        }
        echo "\n";
    }
}

echo "═══════════════════════════════════════════════════════════════════════════\n";
echo "✓ Đã xóa {$duplicateCount} tuitions duplicate\n";
echo "  Tổng tiền xóa: " . number_format($deletedAmount, 0, ',', '.') . " VNĐ\n\n";

echo "Kiểm tra lại dữ liệu:\n";

$totalTuitions = Tuition::count();
$totalAmount = Tuition::sum('amount');
$paidAmount = Tuition::where('status', 'paid')->sum('amount');
$unpaidAmount = Tuition::whereNotIn('status', ['paid'])->sum('amount');

echo "Total tuitions: {$totalTuitions}\n";
echo "Total amount: " . number_format($totalAmount, 0, ',', '.') . " VNĐ\n";
echo "Paid: " . number_format($paidAmount, 0, ',', '.') . " VNĐ\n";
echo "Unpaid: " . number_format($unpaidAmount, 0, ',', '.') . " VNĐ\n";

echo "\n✅ Dữ liệu đã được làm sạch!\n";
?>
