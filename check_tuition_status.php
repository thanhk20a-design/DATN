<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Kiểm tra Tuition Status ===\n\n";

$statuses = DB::table('tuitions')->groupBy('status')->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))->get();

foreach ($statuses as $s) {
    echo "Status '{$s->status}': " . $s->count . " tuitions, Tổng: " . number_format($s->total, 0, ',', '.') . " VNĐ\n";
}

echo "\n";

$unpaid = DB::table('tuitions')->whereIn('status', ['unpaid', 'overdue'])->sum('amount');
$notPaid = DB::table('tuitions')->where('status', '!=', 'paid')->sum('amount');
$total = DB::table('tuitions')->sum('amount');
$paid = DB::table('tuitions')->where('status', 'paid')->sum('amount');

echo "Paid: " . number_format($paid, 0, ',', '.') . " VNĐ\n";
echo "Unpaid (unpaid+overdue): " . number_format($unpaid, 0, ',', '.') . " VNĐ\n";
echo "Not paid (status != paid): " . number_format($notPaid, 0, ',', '.') . " VNđ\n";
echo "Total: " . number_format($total, 0, ',', '.') . " VNĐ\n";
echo "\nCheck: " . number_format($paid, 0, ',', '.') . " + " . number_format($unpaid, 0, ',', '.') . " = " . number_format($paid + $unpaid, 0, ',', '.') . " VNĐ\n";
?>
