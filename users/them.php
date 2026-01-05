<?php
require_once '../database/dbcon.php';
// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
header('Content-Type: text/html; charset=utf-8');
?>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>THÊM NGƯỜI DÙNG</h2>
    <form action="xuly_them.php" method="post">
        <table align="center">
            <tr>
                <td>Họ và tên:</td>
                <td><input type="text" name="fullname" required></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td>Level:</td>
                <td>
                    <select name="level">
                        <option value="1">User</option>
                        <option value="2">Admin</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Thêm">
                    <input type="reset" value="Hủy">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
