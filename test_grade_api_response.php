<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Grade;
use App\Models\Student;

echo "=== TEST API RESPONSE ===\n\n";

// Get a student with grades
$gradeExist = Grade::first();
$student = $gradeExist ? Student::with('user')->find($gradeExist->student_id) : null;

if ($student) {
    echo "Student: {$student->full_name} (ID: {$student->id})\n";
    echo "User: " . ($student->user ? $student->user->email : 'NULL') . "\n\n";
    
    // Simulate what the API returns
    $grade = Grade::where('student_id', $student->id)
        ->with(['schedule' => function($q) {
            $q->with(['classroom' => function($sq) {
                $sq->select('id', 'name', 'subject_id');
                $sq->with(['subject' => function($sqs) {
                    $sqs->select('id', 'name');
                }]);
            }]);
        }, 'student.user'])
        ->first();
    
    if ($grade) {
        echo "Grade as JSON:\n";
        echo json_encode($grade, JSON_PRETTY_PRINT) . "\n\n";
        
        echo "Grade data:\n";
        echo "  ID: {$grade->id}\n";
        echo "  Score: {$grade->score}\n";
        echo "  Student ID: {$grade->student_id}\n";
        echo "  Student Name: " . ($grade->student ? $grade->student->name : 'NULL') . "\n";
        echo "  Student Email: " . ($grade->student ? $grade->student->email : 'NULL') . "\n";
    } else {
        echo "No grades found for this student\n";
    }
} else {
    echo "No students with grades found\n";
}

echo "\n=== DONE ===\n";
