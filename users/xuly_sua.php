<?php
require_once '../database/dbcon.php';
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = intval($_POST["userid"]);
    $fullname = trim(htmlspecialchars(addslashes($_POST["fullname"])));
    $email = trim(htmlspecialchars(addslashes($_POST["email"])));
    $level = intval($_POST["level"]);

    $sql = "UPDATE users SET fullname='$fullname', email='$email', level=$level WHERE userid=$userid";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='quanly.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi cập nhật!'); window.location.href='sua.php?id=$userid';</script>";
    }
    mysqli_close($conn);
}
?>
