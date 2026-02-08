<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=my_project', 'root', '123456');
$stmt = $pdo->query('SELECT id, name FROM classes ORDER BY id');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Class ID: " . $row['id'] . " - " . $row['name'] . "\n";
}
?>
