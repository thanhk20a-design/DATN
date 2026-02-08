<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== Tạo Tuitions Còn Thiếu ===\n\n";

// Lấy tất cả classes
$stmt = $pdo->query('SELECT id, name, tuition_fee, number_of_sessions FROM classes WHERE status != "inactive" ORDER BY id');
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($classes as $class) {
    $classId = $class['id'];
    $className = $class['name'];
    $fee = $class['tuition_fee'];
    $sessions = $class['number_of_sessions'];
    
    echo "Lớp $classId ($className):\n";
    
    // Lấy tất cả học sinh (union từ class_id và pivot)
    $stmt = $pdo->query("
        SELECT id as student_id FROM students WHERE class_id = $classId
        UNION
        SELECT student_id FROM student_classroom WHERE class_id = $classId
    ");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "  Học sinh: " . count($students) . "\n";
    
    foreach ($students as $s) {
        $studentId = $s['student_id'];
        
        // Kiểm tra tuition đã tồn tại
        $stmt = $pdo->prepare('SELECT * FROM tuitions WHERE student_id = ? AND class_id = ?');
        $stmt->execute([$studentId, $classId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$existing) {
            // Tạo tuition
            $amount = $fee * $sessions;
            $stmt = $pdo->prepare('INSERT INTO tuitions (student_id, class_id, amount, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
            $stmt->execute([$studentId, $classId, $amount, 'unpaid']);
            
            // Lấy tên học sinh
            $stuStmt = $pdo->prepare('SELECT full_name FROM students WHERE id = ?');
            $stuStmt->execute([$studentId]);
            $stuRow = $stuStmt->fetch(PDO::FETCH_ASSOC);
            $stuName = $stuRow['full_name'] ?? "Student $studentId";
            
            echo "    ✅ Tạo tuition cho $stuName: " . number_format($amount, 0, ',', '.') . " VNĐ\n";
        }
    }
}

echo "\n=== Hoàn Thành ===\n";
?>
