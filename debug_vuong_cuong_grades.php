<?php
/**
 * Debug: Kiểm tra dữ liệu điểm của học sinh Vương Cường - Lớp Hoá 12-1
 * Chạy: php debug_vuong_cuong_grades.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Student;
use App\Models\Grade;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentReportController;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔════════════════════════════════════════════════════╗\n";
echo "║  DEBUG VƯƠNG CƯỜNG - LỚP HOÁ 12-1                   ║\n";
echo "╚════════════════════════════════════════════════════╝\n\n";

// 1. Tìm học sinh Vương Cường
echo "[1] Tìm học sinh Vương Cường\n";
echo "─────────────────────────────────────────────────────\n";

$student = Student::where('full_name', 'like', '%Vương Cường%')
    ->orWhere('full_name', 'like', '%vương cường%')
    ->first();

if (!$student) {
    echo "❌ Không tìm thấy học sinh Vương Cường\n";
    echo "\nTìm kiếm tất cả học sinh:\n";
    $allStudents = Student::get();
    foreach ($allStudents as $s) {
        echo "  {$s->id}: {$s->full_name}\n";
    }
    exit(1);
}

echo "✅ Tìm thấy: {$student->full_name} (ID: {$student->id})\n";
echo "   Lớp ID: {$student->class_id}\n";

// 2. Kiểm tra lớp
echo "\n[2] Kiểm tra lớp học\n";
echo "─────────────────────────────────────────────────────\n";

if ($student->classroom) {
    $className = $student->classroom->name;
    $classId = $student->classroom->id;
    echo "✅ Lớp: {$className} (ID: {$classId})\n";
    $hasHoa = strpos($className, 'Hoá 12-1') !== false ? "YES" : "NO";
    echo "   Tên lớp có chứa 'Hoá 12-1': {$hasHoa}\n";
} else {
    echo "⚠️  Học sinh không được gán lớp\n";
}

// 3. Kiểm tra dữ liệu điểm trong database
echo "\n[3] Kiểm tra dữ liệu điểm trong database\n";
echo "─────────────────────────────────────────────────────\n";

$allGrades = Grade::where('student_id', $student->id)
    ->with(['teacher', 'classroom', 'schedule', 'student'])
    ->orderBy('created_at', 'desc')
    ->get();

echo "Tổng số bản ghi điểm: {$allGrades->count()}\n\n";

if ($allGrades->count() > 0) {
    echo "Chi tiết các bản ghi:\n";
    foreach ($allGrades as $index => $grade) {
        $className = $grade->classroom ? $grade->classroom->name : 'NULL';
        $teacherName = $grade->teacher ? $grade->teacher->full_name : 'NULL';
        $score = $grade->score ? $grade->score : 'NULL';
        $notes = $grade->notes ? $grade->notes : 'N/A';
        echo "  [{$index}] ID: {$grade->id}\n";
        echo "      Score: {$score}\n";
        echo "      Date: {$grade->created_at->format('d/m/Y H:i:s')}\n";
        echo "      Class: {$className}\n";
        echo "      Teacher: {$teacherName}\n";
        echo "      Notes: {$notes}\n";
        echo "\n";
    }
} else {
    echo "⚠️  Không có bản ghi điểm nào\n";
}

// 4. Phân tích dữ liệu từ API
echo "\n[4] Phân tích dữ liệu từ API\n";
echo "─────────────────────────────────────────────────────\n";

try {
    $request = new Request(['student_id' => $student->id]);
    $controller = new StudentReportController();
    $response = $controller->getGradeReport($request);
    $data = json_decode($response->getContent(), true);
    
    if ($response->status() === 200) {
        echo "✅ API Status: 200\n\n";
        
        echo "Summary từ API:\n";
        echo "  Total Grades: {$data['summary']['total_grades']}\n";
        echo "  Average Score: {$data['summary']['average_score']}\n";
        echo "  Highest: {$data['summary']['highest_score']}\n";
        echo "  Lowest: {$data['summary']['lowest_score']}\n\n";
        
        echo "Records từ API (" . count($data['records']) . " bản ghi):\n";
        foreach ($data['records'] as $index => $record) {
            echo "  [{$index}] Score: {$record['score']}, Date: {$record['created_at']}, Teacher: {$record['teacher_name']}\n";
        }
        
        echo "\nDistribution:\n";
        foreach ($data['distribution'] as $key => $count) {
            echo "  {$key}: {$count}\n";
        }
        
        echo "\nProgress Data (" . count($data['progress']) . " items):\n";
        foreach ($data['progress'] as $index => $progress) {
            echo "  [{$index}] Date: {$progress['date']}, Score: {$progress['score']}\n";
        }
        
        // 5. So sánh database với API
        echo "\n[5] So Sánh Database vs API\n";
        echo "─────────────────────────────────────────────────────\n";
        
        $dbCount = $allGrades->count();
        $dbWithScore = $allGrades->whereNotNull('score')->count();
        $apiCount = count($data['records']);
        
        echo "Database:\n";
        echo "  Tổng bản ghi: {$dbCount}\n";
        echo "  Có score: {$dbWithScore}\n\n";
        
        echo "API:\n";
        echo "  Tổng bản ghi trả về: {$apiCount}\n\n";
        
        if ($dbCount !== $apiCount) {
            echo "⚠️  SỰ KHÔNG ĐỒNG BỘ: Database có {$dbCount} bản ghi nhưng API trả về {$apiCount}\n";
            echo "   Bản ghi bị thiếu: " . ($dbCount - $apiCount) . "\n\n";
            
            // Tìm bản ghi bị thiếu
            echo "Bản ghi trong database nhưng không trong API:\n";
            $apiIds = array_column($data['records'], 'id');
            foreach ($allGrades as $grade) {
                if (!in_array($grade->id, $apiIds)) {
                    $gradeScore = $grade->score ? $grade->score : 'NULL';
                    echo "  ⚠️  Thiếu ID {$grade->id}: Score {$gradeScore}, Date {$grade->created_at->format('d/m/Y')}\n";
                }
            }
        } else {
            echo "✅ Database và API đồng bộ\n";
        }
        
    } else {
        echo "❌ API Error Status: {$response->status()}\n";
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

// 6. Kiểm tra cache
echo "\n[6] Kiểm tra Cache\n";
echo "─────────────────────────────────────────────────────\n";

$cacheClassId = $student->class_id ? $student->class_id : 'all';
$cacheKey = "student_report_{$student->id}_{$cacheClassId}_" . date('Y-m-d');
echo "Cache Key: {$cacheKey}\n";
echo "Cache Value: " . (\Cache::has($cacheKey) ? "EXISTS" : "NOT FOUND") . "\n";

if (\Cache::has($cacheKey)) {
    $cached = \Cache::get($cacheKey);
    echo "Cached data:\n";
    echo json_encode($cached, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}

echo "\n";
