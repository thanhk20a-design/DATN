<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== Fix Dữ Liệu ===\n\n";

// 1. Xóa tuition lỗi (ID 4, amount 50k)
echo "1. Xóa tuition lỗi (ID 4)...\n";
$stmt = $pdo->prepare('DELETE FROM tuitions WHERE id = 4 AND class_id = 18 AND amount = 50000');
$stmt->execute();
echo "   ✅ Đã xóa\n";

// 2. Xóa duplicate enrollment
echo "\n2. Xóa duplicate enrollment...\n";

// Student 4 tại class 18: Ở cả class_id = 18 lẫn pivot = 18
// Giữ class_id, xóa pivot
echo "   - Student 4 at class 18: Xóa từ pivot\n";
$stmt = $pdo->prepare('DELETE FROM student_classroom WHERE student_id = 4 AND class_id = 18');
$stmt->execute();
echo "     ✅ Đã xóa\n";

// Student 7 tại class 19: Ở cả class_id = 19 lẫn pivot = 19
// Giữ class_id, xóa pivot
echo "   - Student 7 at class 19: Xóa từ pivot\n";
$stmt = $pdo->prepare('DELETE FROM student_classroom WHERE student_id = 7 AND class_id = 19');
$stmt->execute();
echo "     ✅ Đã xóa\n";

echo "\n3. Tạo lại tuitions cho student 8 tại class 18...\n";
$stmt = $pdo->prepare('DELETE FROM tuitions WHERE student_id = 8 AND class_id = 18');
$stmt->execute();
$stmt = $pdo->prepare('INSERT INTO tuitions (student_id, class_id, amount, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
$stmt->execute([8, 18, 500000, 'unpaid']);
echo "   ✅ Tạo tuition cho student 8 - 500k\n";

echo "\n=== Hoàn Thành ===\n";
?>
