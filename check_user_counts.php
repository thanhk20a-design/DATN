<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== USER COUNT DEBUG ===\n\n";

// Total users
$stmt = $pdo->query('SELECT COUNT(*) as cnt FROM users');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$totalUsers = $row['cnt'];

// Count by role
$stmt = $pdo->query('SELECT role, COUNT(*) as cnt FROM users GROUP BY role ORDER BY role');
$roleCounts = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $roleCounts[$row['role'] ?? 'NULL'] = $row['cnt'];
    echo ucfirst($row['role'] ?? 'NULL') . ": " . $row['cnt'] . "\n";
}

echo "\nExpected:\n";
echo "  - Admin: 2\n";
echo "  - Teachers (giao_vien): 6\n";
echo "  - Students (hoc_vien): 4\n";
echo "  - Total: 12\n\n";

echo "Actual:\n";
$admin = $roleCounts['admin'] ?? 0;
$teachers = $roleCounts['giao_vien'] ?? 0;
$students = $roleCounts['hoc_vien'] ?? 0;
echo "  - Admin: $admin\n";
echo "  - Teachers: $teachers\n";
echo "  - Students: $students\n";
echo "  - Total: $totalUsers\n\n";

// Show all users
echo "=== ALL USERS ===\n";
$stmt = $pdo->query('SELECT id, username, name, role FROM users ORDER BY role, id');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['id']}, Role: {$row['role']}, Username: {$row['username']}, Name: {$row['name']}\n";
}

// Check users table structure
echo "\n=== USERS TABLE STRUCTURE ===\n";
$stmt = $pdo->query('SHOW COLUMNS FROM users');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "- {$row['Field']}: {$row['Type']} " . ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . "\n";
}

// Check Student and Teacher tables
echo "\n=== STUDENT COUNT ===\n";
$stmt = $pdo->query('SELECT COUNT(*) as cnt FROM students');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Students: " . $row['cnt'] . "\n";

echo "\n=== TEACHER COUNT ===\n";
$stmt = $pdo->query('SELECT COUNT(*) as cnt FROM teachers');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Teachers: " . $row['cnt'] . "\n";
