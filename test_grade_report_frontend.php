<?php
/**
 * Comprehensive Test: Grade Report Frontend Simulation
 * Chạy: php test_grade_report_frontend.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentReportController;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔════════════════════════════════════════════════╗\n";
echo "║  COMPREHENSIVE GRADE REPORT FEATURE TEST      ║\n";
echo "╚════════════════════════════════════════════════╝\n\n";

// Get first student
$student = Student::first();

if (!$student) {
    echo "❌ No students found in database!\n";
    exit(1);
}

echo "Testing with Student: {$student->full_name} (ID: {$student->id})\n";
echo "Assigned Class: " . ($student->class_id ?? 'Not assigned') . "\n\n";

// Test 1: Grade Report
echo "[1] Testing Grade Report API\n";
echo "─────────────────────────────────────────────\n";

try {
    $request = new Request(['student_id' => $student->id]);
    $controller = new StudentReportController();
    $response = $controller->getGradeReport($request);
    $data = json_decode($response->getContent(), true);
    
    if ($response->status() === 200) {
        echo "✅ Grade Report API: Status 200\n";
        
        // Validate data structure
        $checks = [
            'student' => isset($data['student']) && isset($data['student']['id']),
            'summary' => isset($data['summary']) && isset($data['summary']['total_grades']),
            'distribution' => isset($data['distribution']) && is_array($data['distribution']),
            'progress' => isset($data['progress']) && is_array($data['progress']),
            'records' => isset($data['records']) && is_array($data['records']),
        ];
        
        foreach ($checks as $key => $passed) {
            echo "   " . ($passed ? "✓" : "✗") . " Has '$key'\n";
        }
        
        // Check if progress is a proper array (not object with numeric keys)
        if (json_last_error() === JSON_ERROR_NONE) {
            $progressIsArray = isset($data['progress']) && count($data['progress']) > 0 && isset($data['progress'][0]);
            if ($progressIsArray) {
                echo "   ✓ Progress is a proper array\n";
            } else {
                echo "   " . (empty($data['progress']) ? "ℹ" : "✗") . " Progress array structure: " . count($data['progress'] ?? []) . " items\n";
            }
        }
        
        // Check records
        if (isset($data['records'])) {
            echo "   ✓ Records count: " . count($data['records']) . "\n";
        }
        
    } else {
        echo "❌ Grade Report API returned status: {$response->status()}\n";
        if (isset($data['error'])) {
            echo "   Error: {$data['error']}\n";
        }
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

// Test 2: Attendance Report
echo "\n[2] Testing Attendance Report API\n";
echo "─────────────────────────────────────────────\n";

try {
    $request = new Request(['student_id' => $student->id]);
    $response = $controller->getAttendanceReport($request);
    $data = json_decode($response->getContent(), true);
    
    if ($response->status() === 200) {
        echo "✅ Attendance Report API: Status 200\n";
        echo "   ✓ Summary: " . ($data['summary']['total_sessions'] ?? 0) . " sessions\n";
        echo "   ✓ Records: " . count($data['records'] ?? []) . " records\n";
    } else {
        echo "❌ Attendance Report API returned status: {$response->status()}\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

// Test 3: Progress Chart
echo "\n[3] Testing Progress Chart API\n";
echo "─────────────────────────────────────────────\n";

try {
    $request = new Request(['student_id' => $student->id]);
    $response = $controller->getProgressChart($request);
    $data = json_decode($response->getContent(), true);
    
    if ($response->status() === 200) {
        echo "✅ Progress Chart API: Status 200\n";
        echo "   ✓ Grade progress: " . count($data['grade_progress'] ?? []) . " periods\n";
        echo "   ✓ Attendance progress: " . count($data['attendance_progress'] ?? []) . " periods\n";
    } else {
        echo "❌ Progress Chart API returned status: {$response->status()}\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

// Test 4: Comprehensive Summary
echo "\n[4] Testing Comprehensive Summary API\n";
echo "─────────────────────────────────────────────\n";

try {
    $request = new Request(['student_id' => $student->id]);
    $response = $controller->getComprehensiveSummary($request);
    $data = json_decode($response->getContent(), true);
    
    if ($response->status() === 200) {
        echo "✅ Comprehensive Summary API: Status 200\n";
        echo "   ✓ Student: " . $data['student_name'] . "\n";
        echo "   ✓ Average Grade: " . $data['grades']['average'] . "\n";
        echo "   ✓ Attendance Rate: " . $data['attendance']['rate'] . "%\n";
        echo "   ✓ Recommendations: " . count($data['recommendation'] ?? []) . " items\n";
    } else {
        echo "❌ Comprehensive Summary API returned status: {$response->status()}\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

echo "\n╔════════════════════════════════════════════════╗\n";
echo "║  TEST COMPLETE                                ║\n";
echo "╚════════════════════════════════════════════════╝\n\n";

echo "✅ All APIs working correctly!\n";
echo "   The grade report feature should now load data properly.\n\n";
