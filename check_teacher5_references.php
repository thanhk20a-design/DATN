<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== CHECKING TEACHER ID 5 REFERENCES ===\n\n";

// Teacher ID 5 was linked to User ID 6
echo "Looking for references to Teacher ID 5 (previously user_id=6):\n";

// Check if Teacher ID 5 is referenced in class_teacher table
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM class_teacher WHERE teacher_id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  - class_teacher references: " . $row['cnt'] . "\n";

// Check if Teacher ID 5 has any schedules
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM schedules WHERE teacher_id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  - schedules references: " . $row['cnt'] . "\n";

// Check if Teacher ID 5 has any grades
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM grades WHERE teacher_id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "  - grades references: " . $row['cnt'] . "\n";

echo "\n=== TEACHER ID 5 RECORD ===\n";
$stmt = $pdo->query("SELECT * FROM teachers WHERE id = 5");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "Teacher ID 5 not found in teachers table\n";
}

echo "\n=== SOLUTION ===\n";
echo "If Teacher ID 5 has no references in other tables, it's safe to delete it.\n";
echo "Run: DELETE FROM teachers WHERE id = 5;\n";

echo "\nFinal correct counts will be:\n";
echo "  - Admins: 2\n";
echo "  - Teachers: 5\n";
echo "  - Students: 4\n";
echo "  - Total: 11\n";
