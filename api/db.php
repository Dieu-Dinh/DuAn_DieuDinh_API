<?php
$host = "localhost";    // Tên server (thường là localhost)
$user = "root";         // Tài khoản MySQL
$pass = "";             // Mật khẩu MySQL (để trống nếu dùng mặc định XAMPP)
$db   = "nha_thuoc"; // Tên cơ sở dữ liệu bạn đã tạo

// Tạo kết nối
$conn = new mysqli($host, $user, $pass, $db);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset để tránh lỗi tiếng Việt
$conn->set_charset("utf8");
?>
