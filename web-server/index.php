<?php
// web-server/index.php - โค้ด PHP ที่มีช่องโหว่ SQL Injection

// 1. เชื่อมต่อ DB (Service name คือ student_db_server)
$conn = new mysqli('student_db_server', 'root', 'securepassword', 'studentdb');

if ($conn->connect_error) {
    echo "<h1>Database Connection Failed!</h1>";
} else {
    echo "<h1>Database Connected Successfully!</h1>";
}

// 2. ช่องโหว่ SQL Injection
// รับค่า 'user_id' และนำไปใช้ใน SQL Query โดยไม่มีการกรอง
$user_id = $_GET['user_id'] ?? '1'; 

// VULNERABLE CODE: Query ที่รับ input โดยตรง
$sql = "SELECT username, password FROM users WHERE id = $user_id";
$result = $conn->query($sql);

echo "<h2>SQL Query: " . htmlspecialchars($sql) . "</h2>";

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<p>User: " . htmlspecialchars($row['username']) . "</p>";
        echo "<p>Password: " . htmlspecialchars($row['password']) . "</p>";
    }
} else {
    echo "<p>User not found or query failed.</p>";
}

// ลบโค้ด Command Injection เดิมออกไป
// $host = $_GET['host'] ?? 'localhost'; 
// $output = shell_exec("ping -c 1 $host"); 
// echo "<pre>Command Output:\n$output</pre>";

$conn->close();
?>