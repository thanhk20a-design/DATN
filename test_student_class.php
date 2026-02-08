#!/usr/bin/env php
<?php
/**
 * Test Student-to-Class Addition
 */

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\Classroom;

echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║    STUDENT-TO-CLASS ADDITION DIAGNOSTIC TEST                 ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Test 1: Check if tables exist
echo "1. Checking database tables...\n";
$tables = ['students', 'classes', 'student_classroom'];
foreach ($tables as $table) {
    $exists = \Schema::hasTable($table);
    echo "   - $table: " . ($exists ? "✅ EXISTS" : "❌ MISSING") . "\n";
}

// Test 2: Get a student and classroom
echo "\n2. Getting test data...\n";
$student = Student::first();
$classroom = Classroom::first();

if (!$student) {
    echo "   ❌ No students found in database\n";
    exit(1);
}
if (!$classroom) {
    echo "   ❌ No classrooms found in database\n";
    exit(1);
}

echo "   ✅ Student: {$student->full_name} (ID: {$student->id})\n";
echo "   ✅ Classroom: {$classroom->name} (ID: {$classroom->id})\n";

// Test 3: Try to attach student to classroom
echo "\n3. Testing attach operation...\n";

try {
    // First check if already attached
    $alreadyAttached = $student->classrooms()->where('class_id', $classroom->id)->exists();
    
    if ($alreadyAttached) {
        echo "   ℹ️  Student is already attached to this classroom\n";
    } else {
        echo "   Attempting to attach...\n";
        $student->classrooms()->attach($classroom->id);
        echo "   ✅ Attach successful!\n";
    }
    
} catch (\Exception $e) {
    echo "   ❌ ERROR: " . $e->getMessage() . "\n";
    echo "   Error Code: " . $e->getCode() . "\n";
    
    // Print the full trace
    echo "\n   Full Error Trace:\n";
    foreach (explode("\n", $e->getTraceAsString()) as $line) {
        echo "   " . $line . "\n";
    }
}

// Test 4: Check the pivot table
echo "\n4. Checking pivot table data...\n";
$pivotCount = \DB::table('student_classroom')->count();
echo "   Total student-classroom records: $pivotCount\n";

$studentInClass = \DB::table('student_classroom')
    ->where('student_id', $student->id)
    ->where('class_id', $classroom->id)
    ->count();
    
echo "   Records for this student-classroom: $studentInClass\n";

// Test 5: Check relationship loading
echo "\n5. Testing relationship loading...\n";
try {
    $studentClasses = $student->classrooms()->count();
    echo "   ✅ Student's classes: $studentClasses\n";
    
    $classStudents = $classroom->studentsPivot()->count();
    echo "   ✅ Classroom's pivot students: $classStudents\n";
    
} catch (\Exception $e) {
    echo "   ❌ Error loading relationships: " . $e->getMessage() . "\n";
}

// Test 6: Show common issues
echo "\n6. Common Issues & Solutions:\n";
echo "   " . str_repeat("─", 58) . "\n";

// Check column names
$studentColumns = \Schema::getColumnListing('students');
$classroomColumns = \Schema::getColumnListing('classes');
$pivotColumns = \Schema::getColumnListing('student_classroom');

echo "   Student columns: " . implode(', ', $studentColumns) . "\n";
echo "   Classroom columns: " . implode(', ', $classroomColumns) . "\n";
echo "   Pivot columns: " . implode(', ', $pivotColumns) . "\n";

// Check for uniqueness constraint
echo "\n   Checking uniqueness constraint...\n";
$existingAttachment = \DB::table('student_classroom')
    ->where('student_id', $student->id)
    ->where('class_id', $classroom->id)
    ->first();

if ($existingAttachment) {
    echo "   ℹ️  This student-classroom combination already exists\n";
    echo "   (ID: {$existingAttachment->id}, Created: {$existingAttachment->created_at})\n";
}

echo "\n✅ Diagnostic test complete!\n\n";
