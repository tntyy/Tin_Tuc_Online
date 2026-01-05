<?php
session_start();
require_once '../database/dbcon.php';
header('Content-Type: text/html; charset=utf-8');
?>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
    
</head>
<body>
    <h2 >QUẢN LÝ NGƯỜI DÙNG</h2>
    <p><a href="them.php">Thêm người dùng</a></p>
    <table align="center" border="1">
        <tr>
            <th>ID</th>
            <th>Họ và tên</th>
            <th>Username</th>
            <th>Email</th>
            <th>Level</th>
            <th>Sửa</th>
            <th>Xóa</th>
        </tr>
        <?php  
        $sql = "SELECT * FROM users";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            die("Lỗi truy vấn: " . mysqli_error($conn));
        }
        while ($row = mysqli_fetch_array($result)) { 
        ?>
        <tr>
            <td><?php echo $row['userid']; ?></td>
            <td><?php echo $row['fullname']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo ($row['level'] == 2) ? "Admin" : "User"; ?></td>
            <td><a href="sua.php?id=<?php echo $row['userid']; ?>">Sửa</a></td>
            <td><a href="xoa.php?id=<?php echo $row['userid']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
