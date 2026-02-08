<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== CHECKING TEACHER AND STUDENT RECORDS ===\n\n";

// Check all teachers and their users
echo "=== ALL TEACHERS (in teachers table) ===\n";
$stmt = $pdo->query("
    SELECT t.id, t.user_id, COALESCE(u.username, 'NULL') as username, COALESCE(u.name, 'NULL') as name, COALESCE(u.role, 'NULL') as role
    FROM teachers t
    LEFT JOIN users u ON t.user_id = u.id
    ORDER BY t.id
");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Teacher ID: {$row['id']}, User ID: {$row['user_id']}, Username: {$row['username']}, Name: {$row['name']}, Role: {$row['role']}\n";
}

echo "\n";

// Check all students and their users
echo "=== ALL STUDENTS (in students table) ===\n";
$stmt = $pdo->query("
    SELECT s.id, s.user_id, COALESCE(u.username, 'NULL') as username, COALESCE(u.name, 'NULL') as name, COALESCE(u.role, 'NULL') as role
    FROM students s
    LEFT JOIN users u ON s.user_id = u.id
    ORDER BY s.id
");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Student ID: {$row['id']}, User ID: {$row['user_id']}, Username: {$row['username']}, Name: {$row['name']}, Role: {$row['role']}\n";
}

echo "\n=== ORPHANED TEACHER/STUDENT RECORDS (without user) ===\n";
$stmt = $pdo->query("
    SELECT 'teacher' as type, t.id, t.user_id FROM teachers t WHERE t.user_id IS NULL OR t.user_id NOT IN (SELECT id FROM users)
    UNION ALL
    SELECT 'student', s.id, s.user_id FROM students s WHERE s.user_id IS NULL OR s.user_id NOT IN (SELECT id FROM users)
");

$orphanedRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($orphanedRecords)) {
    echo "No orphaned records found.\n";
} else {
    foreach ($orphanedRecords as $record) {
        echo $record['type'] . " ID {$record['id']} has user_id {$record['user_id']} (nonexistent)\n";
    }
}
