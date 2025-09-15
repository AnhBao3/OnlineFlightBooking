<?php
$host = '127.0.0.1'; // Hoặc 'localhost'
$port = '3306'; // Cổng mà MySQL đang lắng nghe
$username = 'root';
$password = ''; // Nhập mật khẩu nếu có
$dbname = 'ofbsphp'; // Đổi thành tên cơ sở dữ liệu của bạn

// Kết nối đến MySQL
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
