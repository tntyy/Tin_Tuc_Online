<?php
require_once '../database/dbcon.php';
session_start();
header('Content-Type: text/html; charset=utf-8');

if (isset($_GET['id'])) {
    $userid = intval($_GET['id']);
    $sql = "SELECT * FROM users WHERE userid=$userid";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);
    if (!$user) {
        echo "<script>alert('Người dùng không tồn tại!'); window.location.href='user_quanly.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Thiếu ID người dùng!'); window.location.href='user_quanly.php';</script>";
    exit();
}
?>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>CHỈNH SỬA NGƯỜI DÙNG</h2>
    <form action="xuly_sua.php" method="post">
        <input type="hidden" name="userid" value="<?php echo $user['userid']; ?>">
        <table align="center">
            <tr>
                <td>Họ và tên:</td>
                <td><input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" value="<?php echo $user['username']; ?>" required readonly></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" value="<?php echo $user['email']; ?>" required></td>
            </tr>
            <tr>
                <td>Level:</td>
                <td>
                    <select name="level">
                        <option value="1" <?php if ($user['level'] == 1) echo "selected"; ?>>User</option>
                        <option value="2" <?php if ($user['level'] == 2) echo "selected"; ?>>Admin</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Cập nhật">
                    <input type="reset" value="Hủy">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
