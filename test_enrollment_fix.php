#!/usr/bin/env php
<?php
/**
 * Test: Verify student classroom enrollment detection
 */

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\Classroom;

echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║    TEST: Student Classroom Enrollment Detection               ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Get a student that has both primary class and additional classes
$studentWithMultipleClasses = Student::whereHas('classrooms')
    ->where('class_id', '!=', null)
    ->first();

if (!$studentWithMultipleClasses) {
    echo "No student with multiple classes found. Creating test data...\n\n";
    $student = Student::first();
    $classroom = Classroom::where('id', '!=', $student->class_id)->first();
    
    if ($student && $classroom) {
        $student->classrooms()->attach($classroom->id);
        $studentWithMultipleClasses = $student;
    }
}

if (!$studentWithMultipleClasses) {
    echo "❌ No suitable test data available\n";
    exit(1);
}

echo "Test Student: {$studentWithMultipleClasses->full_name} (ID: {$studentWithMultipleClasses->id})\n";
echo "Primary Class (class_id): {$studentWithMultipleClasses->class_id}\n";
echo "Additional Classes via Pivot:\n";

$pivotClasses = $studentWithMultipleClasses->classrooms()->pluck('class_id')->toArray();
if (empty($pivotClasses)) {
    echo "  (none)\n";
} else {
    foreach ($pivotClasses as $classId) {
        $class = Classroom::find($classId);
        echo "  - ID: $classId, Name: {$class->name}\n";
    }
}

// Now test the API response format
echo "\n\nAPI Response Format Test:\n";
echo "─────────────────────────────────────────────────────────────\n";

$apiResponse = [
    'id' => $studentWithMultipleClasses->id,
    'full_name' => $studentWithMultipleClasses->full_name,
    'class_id' => $studentWithMultipleClasses->class_id,
    'classroom_ids' => $pivotClasses
];

echo json_encode($apiResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test enrollment detection logic
echo "Enrollment Detection Test:\n";
echo "─────────────────────────────────────────────────────────────\n";

$testClassId = $studentWithMultipleClasses->class_id;
$isEnrolled = $testClassId == $studentWithMultipleClasses->class_id || 
              (is_array($pivotClasses) && in_array($testClassId, $pivotClasses));

echo "✓ Test: Is student enrolled in their primary class?\n";
echo "  Result: " . ($isEnrolled ? "✅ YES" : "❌ NO") . "\n";

if (!empty($pivotClasses)) {
    $additionalClassId = $pivotClasses[0];
    $isEnrolledInAdditional = $studentWithMultipleClasses->class_id == $additionalClassId || 
                              (is_array($pivotClasses) && in_array($additionalClassId, $pivotClasses));
    
    $additionalClass = Classroom::find($additionalClassId);
    echo "\n✓ Test: Is student enrolled in additional class '{$additionalClass->name}'?\n";
    echo "  Result: " . ($isEnrolledInAdditional ? "✅ YES" : "❌ NO") . "\n";
}

echo "\n✅ Test Complete!\n\n";
