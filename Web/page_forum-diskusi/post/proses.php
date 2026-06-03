<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../../cek.php';
include '../../koneksi.php';

$user_id = $_SESSION['id_akun'];

if(isset($_POST['submit'])) {
    $kategori = $_POST['kategori'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d');
    
    $gambar = null;
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../upload/";
        $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
        if(move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $gambar = "upload/" . basename($_FILES["gambar"]["name"]);
        }
    }

    if ($kategori == "jawa") {
        $kategori = "1";
    } else if ($kategori == "dayak") {
        $kategori = "3";
    } else if ($kategori == "bugis") {
        $kategori = "4";
    } else if ($kategori == "batak") {
        $kategori = "2";
    }

    $stmt = $conn->prepare("INSERT INTO posting (id_akun, isi, gambar, id_tag, tanggal) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $isi, $gambar, $kategori, $tanggal);
    if($stmt->execute()) {
        header("Location: ../forum-diskusi.php");
        exit();
    } else {
        echo "Gagal membuat diskusi";
    }
}
?>