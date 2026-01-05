<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
</head>
<body>
<form action="tintuc_xuly_sua.php" method="post" enctype="multipart/form-data">
<?php
require_once '../database/dbcon.php';
$id = $_GET["id"];
$sql = "select *  from tintuc where matin = ".$id;
$result = mysqli_query($conn, $sql);
if($row = mysqli_fetch_array($result)){
?>
<pre>
Mã tin      <input type="text" name="matin" value="<?php echo $row["matin"]?>" 
readonly>   
Mã loại     <?php require_once "tintuc_select.php";?>

Tên tin     <input type="text" name="tentin" value="<?php echo $row["tentin"]?>">
Tóm tắt     <textarea name="tomtat"><?php echo $row["tomtat"]?></textarea>
Nội dung    <textarea name="noidung"><?php echo $row["noidung"]?></textarea>
Hình ảnh    <input type="text" name="hinhanhcu" value="<?php echo
$row["hinhanh"]?>" readonly>
Đổi ảnh     <input type="file" name="hinhanhmoi">

Tác giả     <input type="text" name="tacgia" value="<?php echo $row["tacgia"]?>">
Nổi bật     <input type="text" name="tinnoibat" value="<?php echo
$row["noibat"]?>">
Trạng thái  <input type="text" name="trangthai" value="<?php echo $row["trangthai"]?>">
<input type="submit" value="Lưu thay đổi"> <input type="reset" value="Hủy">

</pre>
<?php
}
mysqli_close($conn);
?>
</form>
</body>
</html>