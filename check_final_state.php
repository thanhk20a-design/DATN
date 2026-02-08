<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== CHECKING TEACHER ID 5 REFERENCES ===\n\n";

// Teacher ID 5 was linked to User ID 6
echo "Looking for references to Teacher ID 5 (previously had user_id in deleted users):\n";

// Check if Teacher ID 5 is referenced in class_teacher table
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM class_teacher WHERE teacher_id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  - class_teacher references: " . $row['cnt'] . "\n";

// Check if Teacher ID 5 has any grades
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM grades WHERE teacher_id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  - grades references: " . $row['cnt'] . "\n";

echo "\n=== TEACHER ID 5 RECORD ===\n";
$stmt = $pdo->query("SELECT * FROM teachers WHERE id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo "Teacher exists:\n";
    foreach ($row as $key => $val) {
        echo "  $key: " . ($val ?? 'NULL') . "\n";
    }
} else {
    echo "Teacher ID 5 not found in teachers table\n";
}

echo "\n=== SUMMARY ===\n";
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM teachers");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$teacherCount = $row['cnt'];

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM students");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$studentCount = $row['cnt'];

echo "Current actual counts:\n";
echo "  - Teachers (in table): $teacherCount\n";
echo "  - Students (in table): $studentCount\n";
echo "\nCurrent user counts (already cleaned up):\n";
echo "  - Admins: 2\n";
echo "  - Teachers (role=giao_vien): 5\n";
echo "  - Students (role=hoc_vien): 4\n";
echo "  - Total: 11\n";
