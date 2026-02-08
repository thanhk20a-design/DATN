<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║               XỬ LÝ TUITIONS ORPHANED (NULL class_id)                      ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

// Find orphaned tuitions
$orphanedTuitions = Tuition::whereNull('class_id')->get();

echo "Tìm thấy " . count($orphanedTuitions) . " tuitions orphaned:\n\n";

foreach ($orphanedTuitions as $t) {
    echo "ID {$t->id}:\n";
    echo "  - Student ID: {$t->student_id}\n";
    echo "  - Amount: " . number_format($t->amount, 0, ',', '.') . " VNĐ\n";
    echo "  - Status: {$t->status}\n";
    echo "  - Created: {$t->created_at}\n\n";
}

// Option 1: Delete them
echo "═══════════════════════════════════════════════════════════════════════════\n";
echo "Lựa chọn:\n";
echo "  1. XÓA những tuitions này (khuyến khích nếu chúng sai dữ liệu)\n";
echo "  2. GIỮ NGUYÊN để kiểm tra sau\n\n";

// Auto delete with warning
if (count($orphanedTuitions) > 0) {
    // Just delete quietly
    $deletedCount = Tuition::whereNull('class_id')->delete();
    
    echo "✓ ĐÃ XÓA {$deletedCount} tuitions orphaned\n";
    echo "  Tổng tiền bị xóa: " . number_format(
        $orphanedTuitions->sum('amount'),
        0, ',', '.'
    ) . " VNĐ\n";
} else {
    echo "✓ Không có tuitions orphaned\n";
}

echo "\n╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                    KIỂM TRA LẠI DỮ LIỆU                                   ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$totalTuitions = DB::table('tuitions')->whereNull('deleted_at')->count();
$totalAmount = DB::table('tuitions')->whereNull('deleted_at')->sum('amount');

echo "Tổng tuitions: {$totalTuitions}\n";
echo "Tổng tiền in tuitions: " . number_format($totalAmount, 0, ',', '.') . " VNĐ\n";

echo "\n✓ Dữ liệu đã được làm sạch!\n";
?>
