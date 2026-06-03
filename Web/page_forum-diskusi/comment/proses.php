<?php
include '../../cek.php';
include '../../koneksi.php';

if(isset($_POST['submit'])) {
    // Ambil dari POST (karena form method POST)
    $id_akun = $_SESSION['id_akun']; // Ambil dari session
    $id_posting = $_POST['id_posting']; // Hidden input
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal = date('Y-m-d H:i:s'); // Tambahkan timestamp untuk komentar
    
    // Validasi
    if(empty($isi)) {
        echo "<script>alert('Komentar tidak boleh kosong.'); 
              window.location.href='commen.php?id=$id_posting';</script>";
        exit;
    }
    
    // Gunakan prepared statement
    $stmt = $conn->prepare("INSERT INTO comment (id_akun, id_posting, isi_comment, tanggal) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id_akun, $id_posting, $isi, $tanggal);
    
    if($stmt->execute()) {
        header("Location: commen.php?id=$id_posting");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>