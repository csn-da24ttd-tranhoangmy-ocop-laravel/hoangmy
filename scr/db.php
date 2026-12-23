<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_ocop";

// Khởi tạo kết nối MySQLi
$conn = new mysqli($host, $user, $pass, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối CSDL thất bại: " . $conn->connect_error);
}

// Thiết lập font UTF-8 tiếng Việt (cho Trà Vinh, Vĩnh Long, Bến Tre)
$conn->set_charset("utf8mb4");
?>
