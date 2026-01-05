<?php header('Content-Type: text/html; charset=utf-8'); ?>
<?php require_once '../database/dbcon.php';
session_start(); ?>
<?php
?>
    
<link rel="stylesheet" type="text/css" href="../css/style.css">
<body>

<?php 
    if (isset($_SESSION['level']) && $_SESSION['level'] == 2){
        echo "<p style='color: red;'>Xin chào " . $_SESSION['username'] . "</p>";

?>
<h2>QUẢN LÝ LOẠI TIN</h2>

<p><a href="loaitin_them.php">Thêm mới</a></p>
<table align="center">
<tr><th>Mã</th><th>Tên loại</th><th>Trạng thái</th><th>Sửa</th><th>Xóa</th></tr>
<?php
        $sql = "Select * From LoaiTin";
        $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_array($result)) {
    ?>
    <tr><td><?php echo $row['maloai']?></td>
        <td><?php echo $row['tenloai']?></td>
        <td><?php if($row['trangthai']==1) echo "Bật";
                else echo "Tắt"; ?></td>
        <td><a href="loaitin_sua.php?id=<?php echo $row['maloai']?>">Sửa</a></td>
        <td><a href="loaitin_xoa.php?id=<?php echo $row['maloai']?>">Xóa</a></td>
    </tr>
<?php 
 }
}else 
header ( "location: ../users/login.php" );
?>
</table>
    <a href="../users/index.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Thoát</a>
    <a href="../users/logout.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Đăng xuất</a>
       
</body>