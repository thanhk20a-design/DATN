<?php
require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = app(\App\Services\RevenueCalculationService::class);

echo "=== Kiểm tra Doanh Thu ===\n";
echo "Tổng doanh thu kỳ vọng: " . number_format($service->calculateTotalExpectedRevenue(), 0, ',', '.') . " VNĐ\n";
echo "Học phí đã thu: " . number_format($service->calculateCollectedRevenue(), 0, ',', '.') . " VNĐ\n";
echo "Học phí chưa thu: " . number_format($service->calculateUnpaidRevenue(), 0, ',', '.') . " VNĐ\n\n";

// Kiểm tra chi tiết từng lớp
echo "=== Kiểm tra từng Lớp Học ===\n";
$classes = \App\Models\Classroom::where('status', '!=', 'inactive')->select('id', 'name', 'tuition_fee', 'number_of_sessions')->get();
foreach ($classes as $class) {
    $studentCount = \DB::table('student_classroom')->where('class_id', $class->id)->distinct('student_id')->count('student_id');
    $tuitionCount = \App\Models\Tuition::where('class_id', $class->id)->count();
    $paidCount = \App\Models\Tuition::where('class_id', $class->id)->where('status', 'paid')->count();
    $totalTuitionAmount = \App\Models\Tuition::where('class_id', $class->id)->sum('amount');
    $paidAmount = \App\Models\Tuition::where('class_id', $class->id)->where('status', 'paid')->sum('amount');
    $unpaidAmount = \App\Models\Tuition::where('class_id', $class->id)->whereIn('status', ['unpaid', 'overdue', 'pending'])->sum('amount');
    $expectedPerClass = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0) * $studentCount;
    
    echo "\nLớp: {$class->name}\n";
    echo "  Học phí/session: " . number_format($class->tuition_fee, 0, ',', '.') . " VNĐ\n";
    echo "  Số buổi: {$class->number_of_sessions}\n";
    echo "  Học sinh (từ student_classroom): {$studentCount}\n";
    echo "  Doanh thu kỳ vọng: " . number_format($expectedPerClass, 0, ',', '.') . " VNĐ\n";
    echo "  Tuitions tổng: {$tuitionCount} | Đã thu: {$paidCount}\n";
    echo "  Tổng tiền tuitions: " . number_format($totalTuitionAmount, 0, ',', '.') . " VNĐ\n";
    echo "  Tiền đã thu: " . number_format($paidAmount, 0, ',', '.') . " VNĐ\n";
    echo "  Tiền chưa thu: " . number_format($unpaidAmount, 0, ',', '.') . " VNĐ\n";
    echo "  >>> Vấn đề: Kỳ vọng=" . number_format($expectedPerClass, 0, ',', '.') . " nhưng tuitions=" . number_format($totalTuitionAmount, 0, ',', '.') . "\n";
}
