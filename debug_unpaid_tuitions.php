<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║              DEBUG: TÌM KIẾM 2 KHOẢN TUITION THIẾU             ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// 1. Tổng số tuitions (bao gồm deleted)
echo "1️⃣  TỔNG SỐ TUITIONS:\n";
$totalIncludingDeleted = DB::table('tuitions')->count();
$totalNotDeleted = DB::table('tuitions')->whereNull('deleted_at')->count();
$totalDeleted = DB::table('tuitions')->whereNotNull('deleted_at')->count();

echo "   - Tất cả (bao gồm xóa mềm): " . $totalIncludingDeleted . "\n";
echo "   - Chưa xóa: " . $totalNotDeleted . "\n";
echo "   - Đã xóa mềm: " . $totalDeleted . "\n\n";

// 2. Breakdown theo status (không xóa)
echo "2️⃣  BREAKDOWN THEO STATUS (deleted_at IS NULL):\n";
$byStatus = DB::table('tuitions')
    ->select('status', DB::raw('COUNT(*) as count'))
    ->whereNull('deleted_at')
    ->groupBy('status')
    ->get();

foreach ($byStatus as $item) {
    echo "   - {$item->status}: " . $item->count . "\n";
}
echo "\n";

// 3. Breakdown theo status (bao gồm deleted)
echo "3️⃣  BREAKDOWN THEO STATUS (bao gồm xóa mềm):\n";
$byStatusAll = DB::table('tuitions')
    ->select('status', DB::raw('COUNT(*) as count'))
    ->groupBy('status')
    ->get();

foreach ($byStatusAll as $item) {
    echo "   - {$item->status}: " . $item->count . "\n";
}
echo "\n";

// 4. Phân loại unpaid status
echo "4️⃣  CHI TIẾT STATUS UNPAID/OVERDUE (deleted_at IS NULL):\n";
$unpaidStatus = DB::table('tuitions')
    ->select('status')
    ->whereIn('status', ['unpaid', 'overdue'])
    ->whereNull('deleted_at')
    ->get();

echo "   Số lượng (unpaid + overdue): " . count($unpaidStatus) . "\n";
foreach ($unpaidStatus as $t) {
    echo "   - " . $t->status . "\n";
}
echo "\n";

// 5. Những status nào được tính là "chưa thu"
echo "5️⃣  NHỮNG STATUS NÀO LÀ 'CHƯA THU':\n";
$allNotPaidStatus = DB::table('tuitions')
    ->select('status', DB::raw('COUNT(*) as count'))
    ->where('deleted_at', 'IS NULL', '!=')  // Dùng whereNull
    ->whereNotNull('status')
    ->where('status', '!=', 'paid')
    ->groupBy('status')
    ->get();

// Dùng cách đúng
$allNotPaidStatus = DB::table('tuitions')
    ->select('status', DB::raw('COUNT(*) as count'))
    ->whereNull('deleted_at')
    ->whereNotNull('status')
    ->where('status', '!=', 'paid')
    ->groupBy('status')
    ->get();

echo "   Các status không phải 'paid':\n";
foreach ($allNotPaidStatus as $item) {
    echo "   - {$item->status}: " . $item->count . "\n";
}
$totalNotPaidCount = $allNotPaidStatus->sum('count');
echo "   Tổng số 'chưa thu': " . $totalNotPaidCount . "\n\n";

// 6. Kiểm tra status là NULL
echo "6️⃣  KIỂM TRA TUITIONS CÓ STATUS = NULL:\n";
$nullStatusCount = DB::table('tuitions')
    ->whereNull('deleted_at')
    ->whereNull('status')
    ->count();
echo "   Số lượng: " . $nullStatusCount . "\n";
if ($nullStatusCount > 0) {
    $nullStatus = DB::table('tuitions')
        ->whereNull('deleted_at')
        ->whereNull('status')
        ->select('id', 'student_id', 'class_id', 'amount', 'status', 'created_at')
        ->get();
    
    foreach ($nullStatus as $t) {
        echo "   - ID: {$t->id}, Student: {$t->student_id}, Class: {$t->class_id}, Amount: {$t->amount}\n";
    }
}
echo "\n";

// 7. Tóm tắt
echo "7️⃣  TÓM TẮT:\n";
$paid = DB::table('tuitions')->where('status', 'paid')->whereNull('deleted_at')->count();
$unpaid = DB::table('tuitions')->whereIn('status', ['unpaid', 'overdue'])->whereNull('deleted_at')->count();
$null = DB::table('tuitions')->whereNull('status')->whereNull('deleted_at')->count();
$other = DB::table('tuitions')
    ->whereNull('deleted_at')
    ->whereNotIn('status', ['paid', 'unpaid', 'overdue'])
    ->whereNotNull('status')
    ->count();

echo "   - Paid: " . $paid . "\n";
echo "   - Unpaid/Overdue: " . $unpaid . "\n";
echo "   - Status NULL: " . $null . "\n";
echo "   - Các status khác: " . $other . "\n";
echo "   - Tổng: " . ($paid + $unpaid + $null + $other) . "\n";
echo "   - Kỳ vọng (13): " . 13 . "\n";
echo "   - Sai khác: " . (13 - ($paid + $unpaid + $null + $other)) . "\n\n";

// 8. Hiển thị chi tiết tất cả tuitions
echo "8️⃣  CHI TIẾT TẤT CẢ TUITIONS (deleted_at IS NULL):\n";
$allTuitions = DB::table('tuitions')
    ->select('id', 'student_id', 'class_id', 'amount', 'status', 'created_at', 'deleted_at')
    ->whereNull('deleted_at')
    ->orderBy('id')
    ->get();

echo "   Tổng số: " . count($allTuitions) . "\n";
foreach ($allTuitions as $t) {
    $status = $t->status ?? 'NULL';
    echo "   ID: {$t->id} | Student: {$t->student_id} | Class: {$t->class_id} | Status: {$status} | Amount: {$t->amount}\n";
}
