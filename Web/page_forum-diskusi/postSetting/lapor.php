<?php
session_start();
include '../../koneksi.php';

// Cek apakah user sudah login
if(!isset($_SESSION['id_akun'])) {
    header("Location: ../../login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id_posting = mysqli_real_escape_string($conn, $_GET['id']);
    $id_akun = $_SESSION['id_akun'];
    
    // Cek apakah postingan ada
    $checkPost = "SELECT id, id_akun FROM posting WHERE id = '$id_posting'";
    $resultPost = mysqli_query($conn, $checkPost);
    
    if(mysqli_num_rows($resultPost) == 0) {
        echo "<script>alert('Postingan tidak ditemukan!'); window.location.href='../../page_forum-diskusi/';</script>";
        exit();
    }
    
    $postData = mysqli_fetch_assoc($resultPost);
    
    // Cek apakah user melaporkan postingan sendiri
    if($postData['id_akun'] == $id_akun) {
        echo "<script>alert('Anda tidak dapat melaporkan postingan Anda sendiri!'); window.location.href='../../page_forum-diskusi/';</script>";
        exit();
    }
    
    // Cek apakah user sudah pernah melaporkan postingan ini
    $checkReport = "SELECT * FROM report WHERE id_posting = '$id_posting' AND id_akun = '$id_akun'";
    $resultReport = mysqli_query($conn, $checkReport);
    
    if(mysqli_num_rows($resultReport) > 0) {
        echo "<script>alert('Anda sudah pernah melaporkan postingan ini sebelumnya!'); window.location.href='../forum-diskusi.php';</script>";
        exit();
    }
    
    // Insert ke tabel report
    $alasan = isset($_POST['alasan']) ? mysqli_real_escape_string($conn, $_POST['alasan']) : 'Melanggar aturan';
    
    $insertReport = "INSERT INTO report (id_posting, id_akun, alasan, created_at) 
                     VALUES ('$id_posting', '$id_akun', '$alasan', NOW())";
    
    if(mysqli_query($conn, $insertReport)) {
        echo "<script>alert('Postingan berhasil dilaporkan! Terima kasih atas laporan Anda.'); window.location.href='../forum-diskusi.php';</script>";
    } else {
        echo "<script>alert('Gagal melaporkan postingan! Silakan coba lagi.'); window.location.href='../forum-diskusi.php';</script>";
    }
} else {
    header("Location: ../forum-diskusi.php");
    exit();
}
?>