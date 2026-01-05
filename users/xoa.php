<?php
require_once '../database/dbcon.php';
// Kiểm tra kết nối
header('Content-Type: text/html; charset=utf-8');

if (isset($_GET['id'])) {
    $userid = intval($_GET['id']);
    
    // Xóa người dùng
    $sql = "DELETE FROM users WHERE userid=$userid";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Xóa người dùng thành công!'); window.location.href='quanly.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa người dùng!'); window.location.href='quanly.php';</script>";
    }
    mysqli_close($conn);
} else {
    echo "<script>alert('Thiếu ID người dùng!'); window.location.href='quanly.php';</script>";
    exit();
}
?>
