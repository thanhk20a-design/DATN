<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use App\Services\RevenueCalculationService;

$service = app(RevenueCalculationService::class);

echo "=== DEBUG calculateUnpaidRevenue ===\n\n";

$unpaid1 = Tuition::whereIn('status', ['unpaid', 'overdue'])->whereNull('deleted_at')->sum('amount');
$unpaid2 = $service->calculateUnpaidRevenue();

echo "Direct query (whereIn [unpaid, overdue]): " . number_format($unpaid1, 0, ',', '.') . " VNĐ\n";
echo "Service method: " . number_format($unpaid2, 0, ',', '.') . " VNĐ\n";

if ($unpaid1 != $unpaid2) {
    echo "⚠ KHÁC NHAU!\n";
} else {
    echo "✓ Match\n";
}

// Check collected
$paid1 = Tuition::where('status', 'paid')->whereNull('deleted_at')->sum('amount');
$paid2 = $service->calculateCollectedRevenue();

echo "\nDirect query (status paid): " . number_format($paid1, 0, ',', '.') . " VNĐ\n";
echo "Service method: " . number_format($paid2, 0, ',', '.') . " VNĐ\n";

if ($paid1 != $paid2) {
    echo "⚠ KHÁC NHAU!\n";
} else {
    echo "✓ Match\n";
}

// Check expected
$expected = $service->calculateTotalExpectedRevenue();
echo "\nExpected revenue: " . number_format($expected, 0, ',', '.') . " VNĐ\n";

// Summary
echo "\n=== TÓNG KẾT ===\n";
echo "Expected: " . number_format($expected, 0, ',', '.') . " VNĐ\n";
echo "Paid: " . number_format($paid1, 0, ',', '.') . " VNĐ\n";
echo "Unpaid: " . number_format($unpaid1, 0, ',', '.') . " VNĐ\n";
echo "Sum: " . number_format($paid1 + $unpaid1, 0, ',', '.') . " VNĐ\n";

echo "\n✓ Expected = Paid + Unpaid: " . ($expected == $paid1 + $unpaid1 ? "YES" : "NO") . "\n";
?>
