<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

// Kiểm tra Hoá 12-1
$stmt = $pdo->prepare('SELECT students.id, full_name FROM students JOIN student_classroom ON students.id = student_classroom.student_id WHERE student_classroom.class_id = 1 ORDER BY students.id');
$stmt->execute();
echo "=== Học sinh trong Hoá 12-1 ===\n";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['full_name'] . " (ID: " . $row['id'] . ")\n";
}

// Kiểm tra tuitions của Hoá 12-1
$stmt = $pdo->prepare('SELECT student_id, amount, status FROM tuitions WHERE class_id = 1 ORDER BY student_id, created_at');
$stmt->execute();
echo "\n=== Tuitions trong Hoá 12-1 ===\n";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Student " . $row['student_id'] . ": " . number_format($row['amount'], 0, ',', '.') . " VNĐ (" . $row['status'] . ")\n";
}
?>
