<?php
/**
 * Test Grade Report API Endpoint
 * Chạy: php test_grade_api_endpoint.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentReportController;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔════════════════════════════════════════════╗\n";
echo "║   TEST GRADE REPORT API ENDPOINT           ║\n";
echo "╚════════════════════════════════════════════╝\n\n";

// Get first student
$student = Student::first();

if (!$student) {
    echo "❌ No students found in database!\n";
    exit(1);
}

echo "Testing with Student ID: {$student->id}\n";
echo "Student Name: {$student->full_name}\n\n";

try {
    // Create a mock request
    $request = new Request(['student_id' => $student->id]);
    
    // Create controller instance
    $controller = new StudentReportController();
    
    // Call the API method
    $response = $controller->getGradeReport($request);
    
    // Get the response data
    $status = $response->status();
    $data = json_decode($response->getContent(), true);
    
    echo "Response Status: {$status}\n";
    echo "Response Data:\n";
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    if ($status === 200) {
        echo "✅ API call successful!\n";
        
        // Validate response structure
        $required_keys = ['student', 'summary', 'distribution', 'by_subject', 'progress', 'records'];
        foreach ($required_keys as $key) {
            if (isset($data[$key])) {
                echo "  ✓ Has '$key'\n";
            } else {
                echo "  ✗ Missing '$key'\n";
            }
        }
    } else {
        echo "❌ API returned status {$status}\n";
        if (isset($data['error'])) {
            echo "Error: {$data['error']}\n";
        }
    }
    
} catch (\Exception $e) {
    echo "❌ Exception occurred!\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n";
