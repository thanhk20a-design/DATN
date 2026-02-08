<?php
define('_DIR_', realpath(__DIR__));
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== Kiểm tra Doanh Thu ===\n";

// Get classes information
$classes = $pdo->query('SELECT id, name, tuition_fee, number_of_sessions FROM classes WHERE status != "inactive"')->fetchAll(PDO::FETCH_ASSOC);

echo "Tổng lớp học: " . count($classes) . "\n\n";

$totalExpected = 0;
$totalCollected = 0;
$totalUnpaid = 0;

foreach ($classes as $class) {
    $studentCount = $pdo->query('SELECT COUNT(DISTINCT id) FROM students WHERE class_id = ' . $class['id'] . ' UNION SELECT COUNT(DISTINCT student_id) FROM student_classroom WHERE class_id = ' . $class['id'])->fetchColumn();
    
    // Tính cách khác - union
    $stmt = $pdo->query('
        SELECT COUNT(DISTINCT student_id) as cnt FROM (
            SELECT id as student_id FROM students WHERE class_id = ' . $class['id'] . '
            UNION
            SELECT student_id FROM student_classroom WHERE class_id = ' . $class['id'] . '
        ) as u
    ');
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $studentCount = $row['cnt'];
    $expectedPerClass = ($class['tuition_fee'] ?? 0) * ($class['number_of_sessions'] ?? 0) * $studentCount;
    
    $tuitionStmt = $pdo->prepare('SELECT COUNT(*) as cnt, SUM(amount) as total FROM tuitions WHERE class_id = ? AND status != "deleted"');
    $tuitionStmt->execute([$class['id']]);
    $tuitionInfo = $tuitionStmt->fetch(PDO::FETCH_ASSOC);
    
    $paidStmt = $pdo->prepare('SELECT SUM(amount) as amt FROM tuitions WHERE class_id = ? AND status = "paid"');
    $paidStmt->execute([$class['id']]);
    $paidAmount = $paidStmt->fetch(PDO::FETCH_ASSOC)['amt'] ?? 0;
    
    $unpaidStmt = $pdo->prepare('SELECT SUM(amount) as amt FROM tuitions WHERE class_id = ? AND status IN ("unpaid", "overdue", "pending")');
    $unpaidStmt->execute([$class['id']]);
    $unpaidAmount = $unpaidStmt->fetch(PDO::FETCH_ASSOC)['amt'] ?? 0;
    
    $totalExpected += $expectedPerClass;
    $totalCollected += $paidAmount;
    $totalUnpaid += $unpaidAmount;
    
    echo "Lớp: {$class['name']}\n";
    echo "  Học phí/session: " . number_format($class['tuition_fee'], 0, ',', '.') . " VNĐ\n";
    echo "  Số buổi: {$class['number_of_sessions']}\n";
    echo "  Học sinh: $studentCount\n";
    echo "  Doanh thu kỳ vọng: " . number_format($expectedPerClass, 0, ',', '.') . " VNĐ\n";
    echo "  Tuitions: {$tuitionInfo['cnt']} | Tổng: " . number_format($tuitionInfo['total'] ?? 0, 0, ',', '.') . " VNĐ\n";
    echo "  Đã thu: " . number_format($paidAmount, 0, ',', '.') . " VNĐ | Chưa thu: " . number_format($unpaidAmount, 0, ',', '.') . " VNĐ\n\n";
}

echo "=== TỔNG HỢP ===\n";
echo "Tổng doanh thu kỳ vọng: " . number_format($totalExpected, 0, ',', '.') . " VNĐ\n";
echo "Tổng đã thu: " . number_format($totalCollected, 0, ',', '.') . " VNĐ\n";
echo "Tổng chưa thu: " . number_format($totalUnpaid, 0, ',', '.') . " VNĐ\n";
