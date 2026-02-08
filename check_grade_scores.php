<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Student;

echo "=== CHECK GRADE SCORES ===\n\n";

// Check if grades exist
$totalGrades = Grade::count();
echo "Total grades in database: $totalGrades\n\n";

if ($totalGrades > 0) {
    echo "Sample grades:\n";
    $grades = Grade::with(['student', 'schedule'])->limit(5)->get();
    foreach ($grades as $g) {
        $studentName = $g->student ? $g->student->full_name : 'NULL';
        $scheduleId = $g->schedule_id;
        $score = $g->score ?? 'NULL';
        echo "  Grade ID: {$g->id}, Schedule: {$scheduleId}, Score: {$score}, Student: {$studentName}\n";
    }
    
    echo "\n--- Check if scores are NULL ---\n";
    $nullScores = Grade::whereNull('score')->count();
    echo "Grades with NULL score: $nullScores\n";
    
    echo "\n--- Check score distribution ---\n";
    $scores = Grade::select(\DB::raw('score, COUNT(*) as count'))->groupBy('score')->orderBy('score', 'asc')->get();
    foreach ($scores as $s) {
        echo "  Score {$s->score}: {$s->count} records\n";
    }
    
    echo "\n--- Check a student's grades ---\n";
    $student = Student::with('classrooms')->first();
    if ($student) {
        echo "Student: {$student->full_name} (ID: {$student->id})\n";
        $studentGrades = Grade::where('student_id', $student->id)->get();
        echo "  Total grades for this student: {$studentGrades->count()}\n";
        foreach ($studentGrades as $g) {
            echo "    Grade ID: {$g->id}, Schedule: {$g->schedule_id}, Score: " . ($g->score ?? 'NULL') . "\n";
        }
    }
} else {
    echo "No grades found in database!\n";
}

echo "\n=== DONE ===\n";
