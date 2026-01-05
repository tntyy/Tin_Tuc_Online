<?php
require_once '../database/dbcon.php';

header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim(htmlspecialchars(addslashes($_POST["fullname"])));
    $username = trim(htmlspecialchars(addslashes($_POST["username"])));
    $email = trim(htmlspecialchars(addslashes($_POST["email"])));
    $password = trim(htmlspecialchars(addslashes($_POST["password"])));
    $level = intval($_POST["level"]);

    // Kiểm tra username đã tồn tại chưa
    $check_query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Username đã tồn tại!'); window.location.href='them.php';</script>";
        exit();
    }

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Thêm người dùng mới vào database
    $sql = "INSERT INTO users (fullname, username, email, password, level) VALUES ('$fullname', '$username', '$email', '$hashed_password', '$level')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Thêm người dùng thành công!'); window.location.href='quanly.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi thêm người dùng!'); window.location.href='them.php';</script>";
    }
    mysqli_close($conn);
}
?>
