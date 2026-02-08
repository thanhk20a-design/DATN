<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\RevenueCalculationService;
use Illuminate\Support\Facades\DB;

$service = app(RevenueCalculationService::class);

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                   KIỂM TRA BÁO CÁO DOANH THU                              ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

// Get all revenue data
$expectedRevenue = $service->calculateTotalExpectedRevenue();
$collectedRevenue = $service->calculateCollectedRevenue();
$unpaidRevenue = $service->calculateUnpaidRevenue();
$revenueByClass = $service->getRevenueByClass();

echo "┌─ TÓNG HỢP DOANH THU ────────────────────────────────────────────────────────┐\n\n";

echo "1️⃣  DOANH THU DỰ KIẾN (Expected Revenue)\n";
echo "    Công thức: Σ(Học phí/buổi × Số buổi × Số học viên)\n";
echo "    Giá trị: " . str_pad(number_format($expectedRevenue, 0, ',', '.'), 20) . " VNĐ\n\n";

echo "2️⃣  DOANH THU THỰC TẾ (Actual Revenue - Collected)\n";
echo "    Công thức: Σ(Học phí → status = 'paid')\n";
echo "    Giá trị: " . str_pad(number_format($collectedRevenue, 0, ',', '.'), 20) . " VNĐ\n\n";

echo "3️⃣  PHẦN CHƯA THU (Uncollected Revenue)\n";
echo "    Công thức: Σ(Học phí → status = 'unpaid' hoặc 'overdue')\n";
echo "    Giá trị: " . str_pad(number_format($unpaidRevenue, 0, ',', '.'), 20) . " VNĐ\n\n";

echo "└────────────────────────────────────────────────────────────────────────────┘\n\n";

echo "┌─ CHI TIẾT TỪNG LỚP ────────────────────────────────────────────────────────┐\n\n";

if ($revenueByClass->isNotEmpty()) {
    foreach ($revenueByClass as $class) {
        echo "📚 {$class->classroom_name}\n";
        echo "   Học phí/buổi: " . number_format($class->tuition_fee ?? 0, 0, ',', '.') . " VNĐ\n";
        echo "   Số buổi: " . ($class->number_of_sessions ?? 0) . "\n";
        echo "   Số học viên: " . ($class->student_count ?? 0) . "\n";
        
        $expectedByClass = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0) * ($class->student_count ?? 0);
        echo "   Doanh thu dự kiến: " . number_format($expectedByClass, 0, ',', '.') . " VNĐ\n";
        echo "   Đã thu: " . number_format($class->collected_amount ?? 0, 0, ',', '.') . " VNĐ\n";
        echo "   Chưa thu: " . number_format($class->unpaid_amount ?? 0, 0, ',', '.') . " VNĐ\n";
        
        if ($expectedByClass > 0) {
            $pct = ($class->collected_amount ?? 0) / $expectedByClass * 100;
            echo "   Tỷ lệ thu: " . number_format($pct, 1) . "%\n";
        }
        
        echo "\n";
    }
} else {
    echo "   Không có dữ liệu\n\n";
}

echo "└────────────────────────────────────────────────────────────────────────────┘\n\n";

// Summary
echo "📊 TÓNG KẾT:\n";
echo "   • Tổng doanh thu dự kiến:   " . number_format($expectedRevenue, 0, ',', '.') . " VNĐ\n";
echo "   • Tổng đã thu:              " . number_format($collectedRevenue, 0, ',', '.') . " VNĐ\n";
echo "   • Tổng chưa thu:            " . number_format($unpaidRevenue, 0, ',', '.') . " VNĐ\n";

if ($expectedRevenue > 0) {
    $collectedPct = ($collectedRevenue / $expectedRevenue) * 100;
    $unpaidPct = ($unpaidRevenue / $expectedRevenue) * 100;
    echo "\n   Tỷ lệ thu:                  " . number_format($collectedPct, 1) . "%\n";
    echo "   Tỷ lệ chưa thu:             " . number_format($unpaidPct, 1) . "%\n";
}

echo "\n✅ Báo cáo doanh thu đã sẵn sàng!\n";
?>
