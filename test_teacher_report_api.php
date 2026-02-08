<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Teacher;
use App\Http\Controllers\TeacherReportController;
use Illuminate\Support\Facades\DB;

echo "=== TEST TEACHER REPORT API ===\n\n";

// Instantiate controller to test the method
$controller = new TeacherReportController();

// Get all teachers
$teachers = Teacher::with('classes')->get();

echo "Testing average grade for all teachers:\n\n";
foreach ($teachers as $teacher) {
    // Get stats via API logic
    $classCount = $teacher->classes->count();
    $grades = DB::table('grades')->where('teacher_id', $teacher->id)->count();
    
    // The controller should calculate avgGrade using the new method
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getTeacherAverageGrade');
    $method->setAccessible(true);
    $avgGrade = $method->invoke($controller, $teacher->id);
    
    echo "Teacher: {$teacher->name} (ID: {$teacher->id})\n";
    echo "  Classes: {$classCount}\n";
    echo "  Total Grades: {$grades}\n";
    echo "  Average Grade (TB of class averages): " . number_format($avgGrade, 2) . "\n\n";
}

echo "=== DONE ===\n";
