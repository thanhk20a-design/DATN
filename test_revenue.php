<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = app(\App\Services\RevenueCalculationService::class);

echo "=== Kiểm tra Doanh Thu (sau sửa) ===\n";
echo "Tổng doanh thu kỳ vọng: " . number_format($service->calculateTotalExpectedRevenue(), 0, ',', '.') . " VNĐ\n";
echo "Học phí đã thu: " . number_format($service->calculateCollectedRevenue(), 0, ',', '.') . " VNĐ\n";
echo "Học phí chưa thu: " . number_format($service->calculateUnpaidRevenue(), 0, ',', '.') . " VNĐ\n";
?>
