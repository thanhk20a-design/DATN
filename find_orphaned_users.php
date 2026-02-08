<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== ORPHANED USERS DEBUG ===\n\n";

// Find teacher users without Teacher record
echo "=== TEACHERS WITHOUT TEACHER RECORD ===\n";
$stmt = $pdo->query("
    SELECT u.id, u.username, u.name, u.role
    FROM users u 
    WHERE u.role = 'giao_vien' 
    AND u.id NOT IN (SELECT DISTINCT user_id FROM teachers WHERE user_id IS NOT NULL)
    ORDER BY u.id
");
$orphanedTeachers = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $orphanedTeachers[] = $row;
    echo "ID: {$row['id']}, Username: {$row['username']}, Name: {$row['name']}\n";
}

echo "\nTotal orphaned teachers: " . count($orphanedTeachers) . "\n";

// Find student users without Student record  
echo "\n=== STUDENTS WITHOUT STUDENT RECORD ===\n";
$stmt = $pdo->query("
    SELECT u.id, u.username, u.name, u.role
    FROM users u 
    WHERE u.role = 'hoc_vien' 
    AND u.id NOT IN (SELECT DISTINCT user_id FROM students WHERE user_id IS NOT NULL)
    ORDER BY u.id
");
$orphanedStudents = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $orphanedStudents[] = $row;
    echo "ID: {$row['id']}, Username: {$row['username']}, Name: {$row['name']}\n";
}

echo "\nTotal orphaned students: " . count($orphanedStudents) . "\n\n";

// Generate commands to clean up
if (!empty($orphanedTeachers)) {
    echo "=== DELETE ORPHANED TEACHER USERS ===\n";
    $ids = array_column($orphanedTeachers, 'id');
    $idList = implode(',', $ids);
    echo "DELETE FROM users WHERE id IN ($idList) AND role = 'giao_vien';\n\n";
}

if (!empty($orphanedStudents)) {
    echo "=== DELETE ORPHANED STUDENT USERS ===\n";
    $ids = array_column($orphanedStudents, 'id');
    $idList = implode(',', $ids);
    echo "DELETE FROM users WHERE id IN ($idList) AND role = 'hoc_vien';\n\n";
}

// Show summary of correct records
echo "=== VALID RECORDS ===\n";
$stmt = $pdo->query("
    SELECT 'teachers' as type, COUNT(*) as cnt FROM teachers
    UNION ALL
    SELECT 'students', COUNT(*) FROM students
");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['type'] . ": " . $row['cnt'] . "\n";
}
