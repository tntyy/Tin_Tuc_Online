<?php
require_once '../database/dbcon.php';
header('Content-Type: text/html; charset=utf-8');
?>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h2>ĐĂNG NHẬP</h2>
    <form action="login_process.php" method="post">
        <table align="center">
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Đăng nhập">
                </td>
            </tr>
        </table>
    </form>
    <p align="center">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
</body>
</html>
