<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Tuition;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════════════════╗\n";
echo "║                 CHI TIẾT CỐ TẤT CẢ TUITIONS                               ║\n";
echo "╚════════════════════════════════════════════════════════════════════════════╝\n\n";

$classes = Classroom::where('status', '!=', 'inactive')->get();

foreach ($classes as $class) {
    $expectedAmount = ($class->tuition_fee ?? 0) * ($class->number_of_sessions ?? 0);
    $tuitions = Tuition::where('class_id', $class->id)->get();
    
    echo "🏫 {$class->name} (Expected: " . number_format($expectedAmount, 0, ',', '.') . " VNĐ/student)\n";
    echo "   ID\tStudent\t\t\tAmount\t\t\tStatus\t\tCreated At\n";
    echo "   " . str_repeat("─", 75) . "\n";
    
    foreach ($tuitions as $t) {
        $student = $t->student;
        $name = substr($student->full_name, 0, 20);
        echo "   {$t->id}\t{$name}\t\t" . number_format($t->amount, 0, ',', '.') 
            . " VNĐ\t\t{$t->status}\t\t{$t->created_at->format('Y-m-d H:i')}\n";
    }
    
    echo "\n";
}
?>
