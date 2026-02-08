<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== VALID USERS (WITH RECORDS) ===\n\n";

// Find actual teachers
echo "=== TEACHERS (WITH TEACHER RECORD) ===\n";
$stmt = $pdo->query("
    SELECT t.id, t.user_id, u.username, u.name
    FROM teachers t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.id
");
$validTeachers = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $validTeachers[$row['user_id']] = $row;
    echo "Teacher ID: {$row['id']}, User ID: {$row['user_id']}, Username: {$row['username']}, Name: {$row['name']}\n";
}

echo "Total: " . count($validTeachers) . "\n\n";

// Find actual students
echo "=== STUDENTS (WITH STUDENT RECORD) ===\n";
$stmt = $pdo->query("
    SELECT s.id, s.user_id, u.username, u.name
    FROM students s
    JOIN users u ON s.user_id = u.id
    ORDER BY s.id
");
$validStudents = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $validStudents[$row['user_id']] = $row;
    echo "Student ID: {$row['id']}, User ID: {$row['user_id']}, Username: {$row['username']}, Name: {$row['name']}\n";
}

echo "Total: " . count($validStudents) . "\n\n";

// Summary
echo "=== SUMMARY ===\n";
echo "After deletion of orphaned users:\n";
$totalAfterCleanup = 2 + count($validTeachers) + count($validStudents);
echo "  - Admins: 2\n";
echo "  - Teachers: " . count($validTeachers) . "\n";
echo "  - Students: " . count($validStudents) . "\n";
echo "  - Total: $totalAfterCleanup\n";

// Commands to fix
echo "\n=== CLEANUP COMMANDS ===\n";
echo "Run these commands in order to fix the user counts:\n\n";

$orphanTeacherIds = "15,17,19,22";
$orphanStudentIds = "4,5,6,10,18,20,24,27";

echo "-- Delete orphaned teacher users\n";
echo "DELETE FROM users WHERE id IN ($orphanTeacherIds) AND role = 'giao_vien';\n\n";

echo "-- Delete orphaned student users\n";
echo "DELETE FROM users WHERE id IN ($orphanStudentIds) AND role = 'hoc_vien';\n\n";

echo "-- Verify the counts\n";
echo "SELECT role, COUNT(*) FROM users GROUP BY role;\n";
