<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== Kiểm tra Lỗi Dữ liệu ===\n\n";

// Kiểm tra student 8 tại class 18
echo "Student 8 - Hoa 12-1 (class 18):\n";
$stmt = $pdo->prepare('SELECT id, amount, status FROM tuitions WHERE student_id = 8 AND class_id = 18');
$stmt->execute();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "  ID: " . $row['id'] . " | Amount: " . $row['amount'] . " | Status: " . $row['status'] . "\n";
}

// Kiểm tra enrollment của student 8
echo "\nStudent 8 enrollment:\n";
$stmt = $pdo->query('SELECT * FROM students WHERE id = 8');
$stu = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  class_id từ students table: " . $stu['class_id'] . "\n";
$stmt = $pdo->query('SELECT class_id FROM student_classroom WHERE student_id = 8');
echo "  Classes từ pivot:\n";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "    - Class: " . $row['class_id'] . "\n";
}

// Kiểm tra student 4 & 7 tại class 19
echo "\nStudent 4 & 7 - Van9 (class 19) tuitions:\n";
$stmt = $pdo->prepare('SELECT student_id, amount FROM tuitions WHERE class_id = 19 AND student_id IN (4, 7) ORDER BY student_id');
$stmt->execute();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "  Student " . $row['student_id'] . ": " . $row['amount'] . "\n";
}

echo "\nStudent 4 enrollment:\n";
$stmt = $pdo->query('SELECT class_id FROM students WHERE id = 4');
$c = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  class_id: " . $c['class_id'] . "\n";
$stmt = $pdo->query('SELECT class_id FROM student_classroom WHERE student_id = 4 ORDER BY class_id');
echo "  pivot classes:";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo " " . $row['class_id'];
}
echo "\n";

echo "\nStudent 7 enrollment:\n";
$stmt = $pdo->query('SELECT class_id FROM students WHERE id = 7');
$c = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  class_id: " . $c['class_id'] . "\n";
$stmt = $pdo->query('SELECT class_id FROM student_classroom WHERE student_id = 7 ORDER BY class_id');
echo "  pivot classes:";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo " " . $row['class_id'];
}
echo "\n";
?>
