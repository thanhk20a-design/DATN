<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== CLEANING UP ORPHANED USERS ===\n\n";

// Orphaned teacher user IDs
$orphanedTeacherIds = [15, 17, 19, 22];
// Orphaned student user IDs  
$orphanedStudentIds = [4, 5, 6, 10, 18, 20, 24, 27];

// Delete orphaned teacher users
$teacherIdList = implode(',', $orphanedTeacherIds);
$stmt = $pdo->exec("DELETE FROM users WHERE id IN ($teacherIdList) AND role = 'giao_vien'");
echo "Deleted " . $stmt . " orphaned teacher users (IDs: $teacherIdList)\n";

// Delete orphaned student users
$studentIdList = implode(',', $orphanedStudentIds);
$stmt = $pdo->exec("DELETE FROM users WHERE id IN ($studentIdList) AND role = 'hoc_vien'");
echo "Deleted " . $stmt . " orphaned student users (IDs: $studentIdList)\n";

echo "\n=== VERIFYING CLEANUP ===\n\n";

// Verify the counts
$stmt = $pdo->query('SELECT COUNT(*) as cnt FROM users');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$totalUsers = $row['cnt'];

$stmt = $pdo->query('SELECT role, COUNT(*) as cnt FROM users GROUP BY role ORDER BY role');
echo "Final user counts:\n";
$sum = 0;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "  - " . ucfirst($row['role']) . ": " . $row['cnt'] . "\n";
    $sum += $row['cnt'];
}

echo "\nTotal Users: $totalUsers\n";
echo "Sum of roles: $sum\n";

if ($totalUsers === 12 && $sum === 12) {
    echo "\n✅ CLEANUP SUCCESSFUL!\n";
    echo "Counts are now correct:\n";
    echo "  - Admin: 2\n";
    echo "  - Teachers: 6\n";
    echo "  - Students: 4\n";
    echo "  - Total: 12\n";
} else {
    echo "\n❌ CLEANUP INCOMPLETE\n";
}
