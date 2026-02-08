<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');

echo "=== Xóa Tuitions Trùng Lặp ===\n\n";

// Student 4: class_id = 18, pivot = [19, 20, 21]
// -> Xóa tuitions cho class 19, 20, 21 từ pivot, giữ lại từ class_id

echo "Student 4:\n";
$tuitions_to_delete = [];

// Lấy tất cả tuitions của student 4
$stmt = $pdo->query('SELECT class_id FROM student_classroom WHERE student_id = 4');
$pivotClasses = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pivotClasses[] = $row['class_id'];
}

// Xóa tuitions cho các class trong pivot (vì chúng từ backfill)
foreach ($pivotClasses as $classId) {
    echo "  - Xóa tuition class $classId (từ pivot)? ";
    
    // Kiểm tra enrollment hiện tại
    $isInPrimary = $pdo->query("SELECT COUNT(*) FROM students WHERE id = 4 AND class_id = $classId")->fetchColumn();
    
    if (!$isInPrimary) {
        $stmt = $pdo->prepare('DELETE FROM tuitions WHERE student_id = 4 AND class_id = ?');
        $stmt->execute([$classId]);
        echo "✅ Xóa\n";
    } else {
        echo "- (Ở cả class_id lẫn pivot nên giữ lại 1 tuition thôi)\n";
    }
}

// Student 7: Xóa từ các lớp trong pivot ngoại trừ class = 19
echo "\nStudent 7:\n";

$primClass = $pdo->query('SELECT class_id FROM students WHERE id = 7')->fetch(PDO::FETCH_ASSOC)['class_id'];
echo "  Primary class: $primClass\n";

$stmt = $pdo->query('SELECT class_id FROM student_classroom WHERE student_id = 7');
$pivotClasses7 = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pivotClasses7[] = $row['class_id'];
}

foreach ($pivotClasses7 as $classId) {
    echo "  - Xóa tuition class $classId (từ pivot)? ";
    
    $isInPrimary = $pdo->query("SELECT COUNT(*) FROM students WHERE id = 7 AND class_id = $classId")->fetchColumn();
    
    if (!$isInPrimary) {
        $stmt = $pdo->prepare('DELETE FROM tuitions WHERE student_id = 7 AND class_id = ?');
        $stmt->execute([$classId]);
        echo "✅ Xóa\n";
    } else {
        echo "- (Ở cả class_id lẫn pivot)\n";
    }
}

echo "\n=== Hoàn Thành ===\n";
?>
