<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECK DATABASE TUITIONS ===\n\n";

$allCount = DB::table('tuitions')->count();
$allSum = DB::table('tuitions')->sum('amount');

echo "ALL Tuitions (including soft-deleted): Count={$allCount}, Sum=" . number_format($allSum, 0, ',', '.') . " VNĐ\n\n";

$statuses = DB::table('tuitions')->groupBy('status')->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))->get();

foreach ($statuses as $s) {
    echo "Status '{$s->status}': Count={$s->count}, Sum=" . number_format($s->total, 0, ',', '.') . " VNĐ\n";
}

echo "\nTotal from status rows: " . number_format($statuses->sum('total'), 0, ',', '.') . " VNĐ\n";
?>
