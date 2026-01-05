<?php
require_once '../database/dbcon.php';
session_start();
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim(htmlspecialchars(addslashes($_POST["username"])));
    $password = trim(htmlspecialchars(addslashes($_POST["password"])));

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['userid'] = $user['userid'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['level'] = $user['level'];
        $_SERVER['fullname'] = $user['fullname'];
        echo "<script>alert('Đăng nhập thành công!'); window.location.href='../loaitin/loaitin_quanly.php';</script>";
    } else {
        echo "<script>alert('Sai tài khoản hoặc mật khẩu!'); window.location.href='login.php';</script>";
    }
    mysqli_close($conn);
}
?>
