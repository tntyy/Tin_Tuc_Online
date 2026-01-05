<?php
session_start();
require_once '../database/dbcon.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != 2) {
    header("location: ../users/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $maloai = intval($_GET['id']);

    // Kiểm tra xem loại tin có đang được sử dụng trong TinTuc không
    $check_query = "SELECT COUNT(*) as total FROM TinTuc WHERE maloai = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "i", $maloai);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    
    if ($row['total'] > 0) {
        echo "<script>alert('Không thể xóa! Vẫn còn tin tức thuộc loại tin này.'); window.location.href='quanly_loaitin.php';</script>";
        exit();
    }

    // Nếu không còn tin tức nào thuộc loại tin này, tiến hành xóa
    $delete_query = "DELETE FROM LoaiTin WHERE maloai = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, "i", $maloai);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Xóa thành công!'); window.location.href='loaitin_quanly.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa!'); window.location.href='loaitin_quanly.php';</script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    header("location: loaitin_quanly.php");
}
?>