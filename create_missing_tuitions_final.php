<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║              TẠO 2 TUITIONS THIẾU                              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// Tuition 1: Student 8 - Class 18 (Hoá 12-1)
$tuition1 = Tuition::create([
    'student_id' => 8,
    'class_id' => 18,
    'amount' => 500000.00,  // 50,000 * 10 buổi
    'status' => 'unpaid'
]);

echo "✓ Tạo Tuition 1:\n";
echo "   - Student: 8\n";
echo "   - Class: 18 (Hoá 12-1)\n";
echo "   - Amount: 500,000 VNĐ\n";
echo "   - ID: {$tuition1->id}\n\n";

// Tuition 2: Student 8 - Class 20 (10A)
$tuition2 = Tuition::create([
    'student_id' => 8,
    'class_id' => 20,
    'amount' => 550000.00,  // 55,000 * 10 buổi
    'status' => 'unpaid'
]);

echo "✓ Tạo Tuition 2:\n";
echo "   - Student: 8\n";
echo "   - Class: 20 (10A)\n";
echo "   - Amount: 550,000 VNĐ\n";
echo "   - ID: {$tuition2->id}\n\n";

// Verify
echo "═══════════════════════════════════════════════════════════════\n";
echo "✅ KIỂM TRA LẠI:\n";

$total = \App\Models\Tuition::whereNull('deleted_at')->count();
$paid = \App\Models\Tuition::where('status', 'paid')->whereNull('deleted_at')->count();
$unpaid = \App\Models\Tuition::whereIn('status', ['unpaid', 'overdue'])->whereNull('deleted_at')->count();

echo "   - Tổng tuitions: " . $total . " (kỳ vọng: 13)\n";
echo "   - Đã thu (paid): " . $paid . "\n";
echo "   - Chưa thu (unpaid/overdue): " . $unpaid . " (kỳ vọng: 12)\n";

if ($total == 13 && $unpaid == 12) {
    echo "\n✅ HOÀN TẤT! Tất cả 13 khoản đã có trong database!\n";
} else {
    echo "\n⚠ Còn sai khác!\n";
}
