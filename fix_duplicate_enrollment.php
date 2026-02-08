<?php
require 'vendor/autoload.php';

use App\Models\Classroom;
use App\Models\Student;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Sửa lỗi duplicate: nếu student có class_id = lớp, hãy xóa khỏi pivot
$classes = [18, 19];

foreach ($classes as $classId) {
    $classroom = Classroom::find($classId);
    
    if (!$classroom) {
        echo "Lớp $classId không tồn tại\n";
        continue;
    }
    
    echo "\n========== FIXING CLASS $classId ==========\n";
    
    // Lấy học sinh từ pivot table
    $pivotStudents = $classroom->studentsPivot()->pluck('students.id')->toArray();
    
    // Lấy học sinh từ primary
    $primaryIds = $classroom->students()->pluck('students.id')->toArray();
    
    // Tìm overlap
    $overlap = array_intersect($primaryIds, $pivotStudents);
    
    if (count($overlap) > 0) {
        echo "Found " . count($overlap) . " students in both primary and pivot:\n";
        
        foreach ($overlap as $studentId) {
            $student = Student::find($studentId);
            echo "  - {$student->full_name} (ID: $studentId)\n";
        }
        
        // Xóa khỏi pivot (vì primary class_id đã đúng)
        echo "Removing from pivot table (keeping primary class)...\n";
        $classroom->studentsPivot()->detach($overlap);
        
        echo "✓ Done\n";
    } else {
        echo "No overlap found\n";
    }
}

// Re-count
echo "\n========== RECOUNTING ==========\n";
foreach ($classes as $classId) {
    $classroom = Classroom::find($classId);
    
    $primaryCount = $classroom->students()->count();
    $pivotCount = $classroom->studentsPivot()->count();
    
    $total = $primaryCount + $pivotCount;
    
    echo "Lớp $classId: primary=$primaryCount, pivot=$pivotCount, total=$total\n";
    
    // Update current_students
    $classroom->update(['current_students' => $total]);
    echo "  ✓ Updated current_students = $total\n";
}
