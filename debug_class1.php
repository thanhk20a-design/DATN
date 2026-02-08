<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

// Classes: 18=Hoá 12-1, 19=Văn9, 20=10A, 21=Hoá 12-2

$classes = [18, 19, 20, 21];

foreach ($classes as $classId) {
    $stmt = $pdo->query('SELECT id, name FROM classes WHERE id = ' . $classId);
    $class = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($class) {
        echo "=== " . $class['name'] . " (ID: " . $class['id'] . ") ===\n";
        
        // Học sinh từ class_id
        $stmt = $pdo->query('SELECT id, full_name FROM students WHERE class_id = ' . $classId . ' ORDER BY id');
        echo "Học sinh từ class_id:\n";
        $count1 = 0;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  - " . $row['full_name'] . " (ID: " . $row['id'] . ")\n";
            $count1++;
        }
        echo "  Tổng: $count1\n";
        
        // Học sinh từ student_classroom pivot
        $stmt = $pdo->query('SELECT students.id, students.full_name FROM students JOIN student_classroom ON students.id = student_classroom.student_id WHERE student_classroom.class_id = ' . $classId . ' ORDER BY students.id');
        echo "Học sinh từ student_classroom:\n";
        $count2 = 0;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  - " . $row['full_name'] . " (ID: " . $row['id'] . ")\n";
            $count2++;
        }
        echo "  Tổng: $count2\n";
        
        // Tuitions
        $stmt = $pdo->query('SELECT student_id, amount, status FROM tuitions WHERE class_id = ' . $classId . ' ORDER BY student_id, created_at');
        echo "Tuitions:\n";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  - Student " . $row['student_id'] . ": " . number_format($row['amount'], 0, ',', '.') . " VNĐ (" . $row['status'] . ")\n";
        }
        echo "\n";
    }
}
?>
