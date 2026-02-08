<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

echo "=== ANÁLISE DE TUITIONS EXTRAS ===\n\n";

// Active classes
$activeClasses = Classroom::where('status', '!=', 'inactive')->get();
$activeClassIds = $activeClasses->pluck('id')->toArray();

echo "Classes ativas: " . count($activeClassIds) . "\n";
foreach ($activeClasses as $class) {
    echo "  - Class {$class->id}: {$class->name}\n";
}

echo "\n=== DISTRIBUIÇÃO DE TUITIONS ===\n\n";

// All tuitions
$allTuitions = DB::table('tuitions')->whereNull('deleted_at')->get();
echo "Total tuitions: " . count($allTuitions) . "\n";

// Unpaid tuitions
$unpaidTuitions = $allTuitions->whereIn('status', ['unpaid', 'overdue']);
$paidTuitions = $allTuitions->where('status', 'paid');

echo "Tuitions não pagas: " . count($unpaidTuitions) . "\n";
echo "Tuitions pagas: " . count($paidTuitions) . "\n\n";

// Group by class
$byClass = $allTuitions->groupBy('class_id');
echo "Tuitions por classe:\n";
$totalByClass = 0;

foreach ($byClass as $classId => $tuitions) {
    $class = Classroom::find($classId);
    $className = $class ? $class->name : "Classe #{$classId} (removida?)";
    $status = $class ? $class->status : "N/A";
    $isActive = in_array($classId, $activeClassIds);
    
    $amount = $tuitions->sum('amount');
    $totalByClass += $amount;
    
    echo "\n  Classe {$classId}: {$className} [{$status}]\n";
    echo "    - Count: " . count($tuitions) . " tuitions\n";
    echo "    - Amount: " . number_format($amount, 0, ',', '.') . " VNĐ\n";
    
    $paidCount = $tuitions->where('status', 'paid')->count();
    $unpaidCount = count($tuitions) - $paidCount;
    echo "    - Paid: {$paidCount}, Unpaid: {$unpaidCount}\n";
}

echo "\nTotal amount in tuitions: " . number_format($totalByClass, 0, ',', '.') . " VNĐ\n";
?>
