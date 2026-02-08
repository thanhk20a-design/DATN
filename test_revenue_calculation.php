<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\RevenueCalculationService;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

$service = app(RevenueCalculationService::class);

echo "========== KIỂM TRA TÍNH TOÁN DOANH THU ==========\n\n";

// 1. Expected Revenue
$expectedRevenue = $service->calculateTotalExpectedRevenue();
echo "1. DOANH THU DỰ KIẾN (Expected Revenue):\n";
echo "   = Σ(Học phí/buổi × Số buổi × Số học viên)\n";
echo "   Tổng cộng: " . number_format($expectedRevenue, 0, ',', '.') . " VNĐ\n\n";

// 2. Chi tiết từng lớp
echo "2. CHI TIẾT TỪNG LỚP:\n";
$classes = Classroom::where('status', '!=', 'inactive')->get();
$totalExpectedByClass = 0;

foreach ($classes as $class) {
    $studentCount = DB::table('students')->where('class_id', $class->id)->count();
    $classExpected = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0) * $studentCount;
    $totalExpectedByClass += $classExpected;
    
    if ($studentCount > 0 || $class->tuition_fee > 0) {
        echo "\n   Lớp: {$class->name}\n";
        echo "   - Học phí/buổi: " . number_format($class->tuition_fee ?? 0, 0, ',', '.') . " VNĐ\n";
        echo "   - Số buổi: " . ($class->number_of_sessions ?? 0) . "\n";
        echo "   - Số học viên: {$studentCount}\n";
        echo "   - Doanh thu kỳ vọng: " . number_format($classExpected, 0, ',', '.') . " VNĐ\n";
    }
}

echo "\n   Tổng doanh thu dự kiến (tính toán): " . number_format($totalExpectedByClass, 0, ',', '.') . " VNĐ\n";
echo "   Tổng doanh thu dự kiến (hàm): " . number_format($expectedRevenue, 0, ',', '.') . " VNĐ\n";
echo "   ✓ Match: " . ($totalExpectedByClass == $expectedRevenue ? "CÓ" : "KHÔNG") . "\n\n";

// 3. Collected Revenue
$collectedRevenue = $service->calculateCollectedRevenue();
$collectedData = DB::table('tuitions')
    ->where('status', 'paid')
    ->whereNull('deleted_at');

echo "3. DOANH THU THỰC TẾ (Collected Revenue):\n";
echo "   = Tổng học phí học viên đã nộp (status = 'paid')\n";
echo "   Số lượng: " . $collectedData->count() . " bản ghi\n";
echo "   Tổng tiền: " . number_format($collectedRevenue, 0, ',', '.') . " VNĐ\n\n";

// 4. Unpaid Revenue
$unpaidRevenue = $service->calculateUnpaidRevenue();
$unpaidData = DB::table('tuitions')
    ->whereIn('status', ['unpaid', 'overdue'])
    ->whereNull('deleted_at');

echo "4. PHẦN CHƯA THU (Unpaid Revenue):\n";
echo "   = Tổng học phí học viên chưa nộp (status = 'unpaid' hoặc 'overdue')\n";
echo "   Số lượng: " . $unpaidData->count() . " bản ghi\n";
echo "   Tổng tiền: " . number_format($unpaidRevenue, 0, ',', '.') . " VNĐ\n\n";

// 5. Kiểm tra nhất quán
echo "5. KIỂM TRA NHẤT QUÁN:\n";
echo "   Doanh thu dự kiến:  " . number_format($expectedRevenue, 0, ',', '.') . " VNĐ\n";
echo "   Đã thu + Chưa thu:  " . number_format($collectedRevenue + $unpaidRevenue, 0, ',', '.') . " VNĐ\n";

$difference = abs($expectedRevenue - ($collectedRevenue + $unpaidRevenue));
echo "   Chênh lệch:         " . number_format($difference, 0, ',', '.') . " VNĐ\n";

if ($difference <= 1000) {
    echo "   ✓ DỮ LIỆU NHẤT QUÁN\n";
} else {
    echo "   ⚠ CÓ CHÊNH LỆCH - Kiểm tra dữ liệu\n";
}

echo "\n========== KẾT THÚC KIỂM TRA ==========\n";
?>
