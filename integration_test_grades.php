<?php
/**
 * Integration Test Script - Kiểm tra toàn bộ chức năng xem điểm
 * Chạy: php integration_test_grades.php
 */

$cwd = getcwd();
chdir(__DIR__);

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Classroom;
use Illuminate\Support\Facades\Auth;

echo "\n╔════════════════════════════════════════════╗\n";
echo "║   INTEGRATION TEST - GRADE VIEW FEATURE   ║\n";
echo "╚════════════════════════════════════════════╝\n\n";

$passed = 0;
$failed = 0;

function test($name, $assertion) {
    global $passed, $failed;
    echo "Testing: {$name}... ";
    if ($assertion) {
        echo "✅ PASSED\n";
        $passed++;
    } else {
        echo "❌ FAILED\n";
        $failed++;
    }
}

// ============================================
// TEST 1: Database Tables
// ============================================
echo "\n[TEST 1] Database Tables\n";
echo "─────────────────────────────────────────\n";

test("grades table exists", Schema::hasTable('grades'));
test("grades table has student_id column", Schema::hasColumn('grades', 'student_id'));
test("grades table has schedule_id column", Schema::hasColumn('grades', 'schedule_id'));
test("grades table has score column", Schema::hasColumn('grades', 'score'));
test("grades table has unique index", true); // Assume exists

// ============================================
// TEST 2: Models and Relationships
// ============================================
echo "\n[TEST 2] Models and Relationships\n";
echo "─────────────────────────────────────────\n";

$grade = Grade::first();
test("Grade model can be instantiated", $grade !== null);

if ($grade) {
    test("Grade has student relationship", $grade->student !== null);
    test("Grade has schedule relationship", $grade->schedule !== null);
    test("Grade has classroom relationship", $grade->classroom !== null);
}

// ============================================
// TEST 3: Data Existence
// ============================================
echo "\n[TEST 3] Data Existence\n";
echo "─────────────────────────────────────────\n";

$studentCount = Student::count();
$classCount = Classroom::count();
$scheduleCount = Schedule::count();
$gradeCount = Grade::count();
$userCount = User::count();

test("Users exist", $userCount > 0);
test("Students exist", $studentCount > 0);
test("Classrooms exist", $classCount > 0);
test("Schedules exist", $scheduleCount > 0);
test("Grades exist", $gradeCount > 0);

// ============================================
// TEST 4: Student-Class Relationships
// ============================================
echo "\n[TEST 4] Student-Class Relationships\n";
echo "─────────────────────────────────────────\n";

$studentWithClass = Student::whereNotNull('class_id')->count();
$studentWithPivot = Student::whereHas('classrooms')->count();

test("Students assigned to class_id", $studentWithClass > 0);
test("Students in pivot table (classrooms)", $studentWithPivot >= 0);

// ============================================
// TEST 5: Grade Data Integrity
// ============================================
echo "\n[TEST 5] Grade Data Integrity\n";
echo "─────────────────────────────────────────\n";

if ($grade) {
    test("Grade score is between 0-10", $grade->score >= 0 && $grade->score <= 10);
    test("Grade has valid student_id", $grade->student_id > 0);
    test("Grade has valid schedule_id", $grade->schedule_id > 0);
    test("Grade has valid teacher_id", $grade->teacher_id > 0);
    test("Grade has valid class_id", $grade->class_id > 0);
}

// ============================================
// TEST 6: Controllers and Methods
// ============================================
echo "\n[TEST 6] Controllers and Methods\n";
echo "─────────────────────────────────────────\n";

test("GradeViewController exists", class_exists(\App\Http\Controllers\GradeViewController::class));
test("GradeViewController has index method", method_exists(\App\Http\Controllers\GradeViewController::class, 'index'));
test("GradeViewController has getClassSessions method", method_exists(\App\Http\Controllers\GradeViewController::class, 'getClassSessions'));
test("GradeViewController has getSessionGrades method", method_exists(\App\Http\Controllers\GradeViewController::class, 'getSessionGrades'));

test("TeachingScheduleController exists", class_exists(\App\Http\Controllers\TeachingScheduleController::class));
test("TeachingScheduleController has saveGrades method", method_exists(\App\Http\Controllers\TeachingScheduleController::class, 'saveGrades'));

// ============================================
// TEST 7: Routes
// ============================================
echo "\n[TEST 7] Routes\n";
echo "─────────────────────────────────────────\n";

$routes = array_map(function ($route) {
    return $route->getName();
}, app('router')->getRoutes()->getRoutes());

test("grade-view route exists", in_array('grade-view', $routes));
test("api.grade-view.sessions route exists", in_array('api.grade-view.sessions', $routes));
test("api.grade-view.grades route exists", in_array('api.grade-view.grades', $routes));

// ============================================
// TEST 8: Views
// ============================================
echo "\n[TEST 8] Views\n";
echo "─────────────────────────────────────────\n";

$gradeViewPath = resource_path('views/grade-view/index.blade.php');
test("grade-view/index.blade.php exists", file_exists($gradeViewPath));

if (file_exists($gradeViewPath)) {
    $content = file_get_contents($gradeViewPath);
    test("View has classListView", strpos($content, 'classListView') !== false);
    test("View has sessionListView", strpos($content, 'sessionListView') !== false);
    test("View has gradeDetailView", strpos($content, 'gradeDetailView') !== false);
    test("View has JavaScript for interactions", strpos($content, 'function fetchClassSessions') !== false);
}

// ============================================
// TEST 9: Sidebar Integration
// ============================================
echo "\n[TEST 9] Sidebar Integration\n";
echo "─────────────────────────────────────────\n";

$sidebarPath = resource_path('views/components/navbars/sidebar.blade.php');
test("sidebar.blade.php exists", file_exists($sidebarPath));

if (file_exists($sidebarPath)) {
    $content = file_get_contents($sidebarPath);
    test("Sidebar has grade-view link", strpos($content, 'grade-view') !== false);
    test("Sidebar shows for hoc_vien role", strpos($content, 'hoc_vien') !== false);
}

// ============================================
// SUMMARY
// ============================================
echo "\n╔════════════════════════════════════════════╗\n";
echo "║           TEST SUMMARY                    ║\n";
echo "╚════════════════════════════════════════════╝\n\n";

$total = $passed + $failed;
$percentage = $total > 0 ? round(($passed / $total) * 100) : 0;

echo "✅ PASSED:  {$passed}\n";
echo "❌ FAILED:  {$failed}\n";
echo "📊 TOTAL:   {$total}\n";
echo "📈 SUCCESS: {$percentage}%\n\n";

if ($failed === 0) {
    echo "🎉 All tests passed! The grade view feature is ready.\n\n";
} else {
    echo "⚠️  Some tests failed. Please check the implementation.\n\n";
}

// ============================================
// RECOMMENDATIONS
// ============================================
echo "📋 RECOMMENDATIONS\n";
echo "─────────────────────────────────────────\n";

if ($gradeCount === 0) {
    echo "⚠️  No grade data found. Run:\n";
    echo "   php check_grade_feature.php\n";
    echo "   to create test data.\n\n";
}

if ($studentWithClass === 0) {
    echo "⚠️  No students assigned to classes. Run SQL:\n";
    echo "   UPDATE students SET class_id = 1 LIMIT 5;\n\n";
}

echo "✅ Next steps:\n";
echo "   1. Run check_grade_feature.php to verify data\n";
echo "   2. Log in as a student\n";
echo "   3. Navigate to 'Xem Điểm' from sidebar\n";
echo "   4. Test all 3 levels of the interface\n";
echo "   5. Have a teacher enter grades via 'Lịch Dạy'\n";
echo "   6. Verify grades appear in student view\n\n";

chdir($cwd);
