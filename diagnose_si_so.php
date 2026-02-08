<?php
require 'vendor/autoload.php';

use App\Models\Classroom;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Kiểm tra lớp 18 và 19
$classes = [18, 19];

foreach ($classes as $classId) {
    $classroom = Classroom::find($classId);
    
    if (!$classroom) {
        echo "Lớp $classId không tồn tại\n";
        continue;
    }
    
    echo "\n========== LỚP $classId: {$classroom->name} ==========\n";
    echo "Sĩ số trong DB (current_students): {$classroom->current_students}\n";
    
    // Đếm học sinh primary (class_id = lớp)
    $primaryCount = $classroom->students()->count();
    echo "Học sinh primary (class_id = $classId): $primaryCount\n";
    
    if ($primaryCount > 0) {
        $primary = $classroom->students()->get();
        foreach ($primary as $s) {
            echo "  - {$s->full_name} (ID: {$s->id})\n";
        }
    }
    
    // Đếm học sinh từ pivot (student_classroom)
    $pivotCount = $classroom->studentsPivot()->count();
    echo "Học sinh từ pivot table: $pivotCount\n";
    
    if ($pivotCount > 0) {
        $pivot = $classroom->studentsPivot()->get();
        foreach ($pivot as $s) {
            echo "  - {$s->full_name} (ID: {$s->id})\n";
        }
    }
    
    // Tính tổng đúng
    $totalUnique = $classroom->students()->pluck('id')
        ->merge($classroom->studentsPivot()->pluck('id'))
        ->unique()
        ->count();
    
    echo "Tổng học sinh (unique): $totalUnique\n";
    echo "✓ Sĩ số nên là: $totalUnique (hiện tại là: {$classroom->current_students})\n";
}
