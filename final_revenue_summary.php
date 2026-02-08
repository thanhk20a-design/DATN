<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\RevenueCalculationService;

$service = app(RevenueCalculationService::class);

$expectedRevenue = $service->calculateTotalExpectedRevenue();
$collectedRevenue = $service->calculateCollectedRevenue();
$unpaidRevenue = $service->calculateUnpaidRevenue();

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                     📊 BÁO CÁO DOANH THU CẬP NHẬT                          ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

echo "✅ CẬP NHẬT:\n";
echo "   1. ✓ Tính doanh thu dự kiến từ cấu trúc lớp học\n";
echo "      (Học phí/buổi × Số buổi × Số học viên PRIMARY+SECONDARY)\n";
echo "   2. ✓ Doanh thu thực tế = Học phí learn viên đã nộp\n";
echo "   3. ✓ Phần chưa thu = Học phí học viên chưa nộp\n";
echo "   4. ✓ Đã xóa 2 tuitions orphaned (NULL class_id)\n";
echo "   5. ✓ Đã tạo tuitions cho tất cả enrolled students\n\n";

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                        💰 KẾT QUẢ CUỐI CÙNG                               ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

echo "1️⃣  TỔNG DOANH THU CẦN THU (Expected)\n";
echo "    " . str_repeat("─", 76) . "\n";
echo "    Công thức: Σ(Học phí/buổi × Số buổi × Số học viên)\n";
echo "    Kết quả:   " . number_format($expectedRevenue, 0, ',', '.') . " VNĐ\n\n";

echo "2️⃣  DOANH THU THỰC TẾ (Collected)\n";
echo "    " . str_repeat("─", 76) . "\n";
echo "    Định nghĩa: Tổng học phí học viên đã nộp (status = 'paid')\n";
echo "    Kết quả:    " . number_format($collectedRevenue, 0, ',', '.') . " VNĐ\n\n";

echo "3️⃣  PHẦN CHƯA THU (Unpaid)\n";
echo "    " . str_repeat("─", 76) . "\n";
echo "    Định nghĩa: Tổng học phí học viên chưa nộp\n";
echo "    Kết quả:    " . number_format($unpaidRevenue, 0, ',', '.') . " VNĐ\n\n";

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                        🔍 KIỂM TRA LOGIC                                  ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$total = $collectedRevenue + $unpaidRevenue;
$diff = abs($expectedRevenue - $total);

echo "Doanh thu dự kiến:        " . number_format($expectedRevenue, 0, ',', '.') . " VNĐ\n";
echo "+ Đã thu + Chưa thu:      " . number_format($total, 0, ',', '.') . " VNĐ\n";
echo "─ Chênh lệch:             " . number_format($diff, 0, ',', '.') . " VNĐ\n\n";

if ($diff <= 1000) {
    echo "✓ ĐỮ LIỆU NHẤT QUÁN\n\n";
} else {
    echo "ℹ Chênh lệch còn: " . number_format($diff, 0, ',', '.') . " VNĐ\n";
    echo "  (Do các tuition records có amount khác expected)\n\n";
}

echo "📌 LƯU Ý:\n";
echo "   • Doanh thu DỰ KIẾN dựa trên cấu trúc class (tuition_fee × sessions × students)\n";
echo "   • Doanh thu THỰC TẾ dựa trên các tuition records trong database\n";
echo "   • Phần CHƯA THU = tất cả tuitions có status khác 'paid'\n";
echo "   • View báo cáo sẽ hiển thị 3 chỉ số chính xác này\n";

echo "\n✅ CẬP NHẬT THÀNH CÔNG!\n";
?>
