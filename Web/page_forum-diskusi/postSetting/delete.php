<?php
session_start();
include '../../koneksi.php'; // Sesuaikan dengan file koneksi Anda

// Cek apakah user sudah login
if(!isset($_SESSION['id_akun'])) {
    header("Location: ../../login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id_posting = mysqli_real_escape_string($conn, $_GET['id']);
    $id_akun = $_SESSION['id_akun'];
    
    // Cek apakah postingan ada dan ambil data gambarnya
    $checkQuery = "SELECT id_akun, gambar FROM posting WHERE id = '$id_posting'";
    $checkResult = mysqli_query($conn, $checkQuery);
    $checkData = mysqli_fetch_assoc($checkResult);
    
    // Jika postingan tidak ditemukan
    if(!$checkData) {
        echo "<script>alert('Postingan tidak ditemukan!'); window.location.href='../../page_forum-diskusi/';</script>";
        exit();
    }
    
    // Jika bukan pemilik postingan dan bukan admin, tolak
    if($checkData['id_akun'] != $id_akun && (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')) {
        echo "<script>alert('Anda tidak memiliki izin untuk menghapus postingan ini!'); window.location.href='../../page_forum-diskusi/';</script>";
        exit();
    }
    
    // Hapus file gambar jika ada
    if(!empty($checkData['gambar']) && file_exists("../../" . $checkData['gambar'])) {
        unlink("../../" . $checkData['gambar']);
    }
    
    // Hapus komentar terkait
    $deleteComments = "DELETE FROM comment WHERE id_posting = '$id_posting'";
    mysqli_query($conn, $deleteComments);
    
    // Hapus report terkait (perbaikan: dari tabel report, BUKAN dari tabel posting)
    $deleteReports = "DELETE FROM report WHERE id_posting = '$id_posting'";
    mysqli_query($conn, $deleteReports);
    
    // Hapus postingan
    $deletePost = "DELETE FROM posting WHERE id = '$id_posting'";
    
    if(mysqli_query($conn, $deletePost)) {
        echo "<script>alert('Postingan berhasil dihapus!'); window.location.href='../forum-diskusi.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus postingan!'); window.location.href='../page_forum-diskusi/';</script>";
    }
} else {
    header("Location: ../forum-diskusi.php");
    exit();
}
?>