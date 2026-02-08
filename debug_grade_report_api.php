<?php
/**
 * Debug Grade Report API
 * Chạy: php debug_grade_report_api.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Grade;
use App\Models\Student;
use App\Models\Classroom;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔════════════════════════════════════════════╗\n";
echo "║   DEBUG GRADE REPORT API                   ║\n";
echo "╚════════════════════════════════════════════╝\n\n";

// 1. Check students
echo "[1] Checking Students\n";
echo "─────────────────────────────────────────\n";
$students = Student::count();
echo "Total students: {$students}\n";

if ($students > 0) {
    $student = Student::first();
    echo "Sample student - ID: {$student->id}, Name: {$student->full_name}\n";
} else {
    echo "❌ No students found!\n";
}

// 2. Check Grades
echo "\n[2] Checking Grades\n";
echo "─────────────────────────────────────────\n";
$gradeCount = Grade::count();
echo "Total grades: {$gradeCount}\n";

if ($gradeCount > 0) {
    $grades = Grade::with(['student', 'teacher', 'classroom'])->limit(3)->get();
    echo "Sample grades:\n";
    foreach ($grades as $g) {
        $studentName = $g->student ? $g->student->full_name : 'NULL';
        $className = $g->classroom ? $g->classroom->name : 'NULL';
        echo "  ID: {$g->id}, Student: {$studentName}, Score: " . ($g->score ?? 'NULL') . ", Class: {$className}\n";
    }
} else {
    echo "❌ No grades found!\n";
}

// 3. Test the API directly
echo "\n[3] Testing Grade Report API Logic\n";
echo "─────────────────────────────────────────\n";

if ($students > 0) {
    $student = Student::first();
    $studentId = $student->id;
    echo "Testing with Student ID: {$studentId}\n";
    
    try {
        $query = Grade::where('student_id', $studentId);
        
        if ($student->class_id) {
            $query->where('class_id', $student->class_id);
        }
        
        $grades = $query->with(['teacher', 'classroom', 'schedule'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        echo "Grades found for this student: " . $grades->count() . "\n";
        
        // Test calculations
        $averageScore = $grades->count() > 0 
            ? round($grades->whereNotNull('score')->avg('score'), 2)
            : 0;
        echo "Average score: {$averageScore}\n";
        
        // Test distribution
        $gradesNotNull = $grades->whereNotNull('score');
        $gradeDistribution = [
            'xuat_sac' => $gradesNotNull->where('score', '>', 9)->count(),
            'gioi' => $gradesNotNull->whereBetween('score', [8, 9])->count(),
            'kha' => $gradesNotNull->whereBetween('score', [6.5, 7.9])->count(),
            'trung_binh' => $gradesNotNull->whereBetween('score', [5, 6.4])->count(),
            'yeu' => $gradesNotNull->where('score', '<', 5)->count(),
        ];
        
        echo "Distribution: ";
        echo json_encode($gradeDistribution) . "\n";
        
        // Test records
        $records = $grades->map(function ($grade) {
            $teacherName = $grade->teacher ? $grade->teacher->full_name : 'N/A';
            $classroomName = $grade->classroom ? $grade->classroom->name : 'N/A';
            return [
                'id' => $grade->id,
                'created_at' => $grade->created_at->format('d/m/Y'),
                'score' => $grade->score ?? 'N/A',
                'teacher_name' => $teacherName,
                'classroom_name' => $classroomName,
                'notes' => $grade->notes ?? '',
            ];
        })->filter(function ($record) {
            return $record['score'] !== 'N/A';
        })->values();
        
        echo "Valid records (with scores): " . $records->count() . "\n";
        if ($records->count() > 0) {
            echo "First record: " . json_encode($records[0]) . "\n";
        } else {
            echo "⚠️  No records with scores found!\n";
        }
        
        echo "\n✅ API logic works correctly!\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . "\n";
        echo "Line: " . $e->getLine() . "\n";
        echo "\nStack trace:\n";
        echo $e->getTraceAsString() . "\n";
    }
}

// 4. Check database connection
echo "\n[4] Database Connection Check\n";
echo "─────────────────────────────────────────\n";
try {
    \DB::connection()->getPdo();
    echo "✅ Database connection OK\n";
} catch (\Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
}

echo "\n";
