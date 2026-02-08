<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Classroom;

echo "=== TEST TEACHER AVERAGE GRADE (TB CÁC LỚP) ===\n\n";

// Get a teacher
$teacher = Teacher::with('classes')->first();

if (!$teacher) {
    echo "No teacher found\n";
    exit(1);
}

echo "Teacher: {$teacher->name} (ID: {$teacher->id})\n";
echo "Classes: " . $teacher->classes->count() . "\n\n";

// Calculate average the new way (average of class averages)
echo "--- NEW WAY: Average of Class Averages ---\n";

$classAverages = [];
foreach ($teacher->classes as $class) {
    $avgScore = Grade::where('class_id', $class->id)
        ->where('teacher_id', $teacher->id)
        ->avg('score');
    
    $gradeCount = Grade::where('class_id', $class->id)
        ->where('teacher_id', $teacher->id)
        ->count();
    
    echo "Class: {$class->name} (ID: {$class->id})\n";
    echo "  - Grade Count: {$gradeCount}\n";
    echo "  - Class Average: " . ($avgScore ? number_format($avgScore, 2) : "N/A (no grades)") . "\n";
    
    if (!is_null($avgScore)) {
        $classAverages[] = $avgScore;
    }
}

if (!empty($classAverages)) {
    echo "\nClass Averages: " . implode(', ', array_map(function($a) { return number_format($a, 2); }, $classAverages)) . "\n";
    $overallAvg = array_sum($classAverages) / count($classAverages);
    echo "Overall Average (TB of class TBs): " . number_format($overallAvg, 2) . "\n";
} else {
    echo "\nNo grades found for any class\n";
}

// For comparison - old way (direct average)
echo "\n--- OLD WAY: Direct Average of All Grades ---\n";
$directAvg = Grade::where('teacher_id', $teacher->id)->avg('score');
$totalGrades = Grade::where('teacher_id', $teacher->id)->count();
echo "Total Grades: {$totalGrades}\n";
echo "Direct Average: " . ($directAvg ? number_format($directAvg, 2) : "N/A") . "\n";

echo "\n=== DONE ===\n";
