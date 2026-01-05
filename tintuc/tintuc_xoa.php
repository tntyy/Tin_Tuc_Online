<?php
require_once '../database/dbcon.php';
$maloai = $_GET["id"];
$sql = "delete  from tintuc where matin = $maloai";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("location: tintuc_quanly.php");
?>