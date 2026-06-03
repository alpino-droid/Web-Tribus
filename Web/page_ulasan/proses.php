<?php
include '../cek.php';
include '../koneksi.php';

// Cek apakah form sudah disubmit
if(isset($_POST['submit'])) {
    
    // Ambil data dari form
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    
    // Cek apakah user sudah login
    if(isset($_SESSION['id_akun'])) {
        $id_akun = $_SESSION['id_akun'];
    } else {
        $id_akun = NULL; // Anonymous user
    }
    
    // Validasi input
    $errors = array();
    
    if(empty($rating)) {
        $errors[] = "Pilih rating terlebih dahulu.";
    }
    
    if(empty($komentar)) {
        $errors[] = "Komentar tidak boleh kosong.";
    } elseif(strlen($komentar) < 5) {
        $errors[] = "Komentar minimal 5 karakter.";
    }
    
    // Jika ada error
    if(!empty($errors)) {
        $error_msg = implode("\\n", $errors);
        echo "<script>
                alert('$error_msg');
                window.location.href = 'ulasan.php';
              </script>";
        exit;
    }
    
    // Query INSERT menggunakan Prepared Statement (aman dari SQL injection)
    $stmt = $conn->prepare("INSERT INTO ulasan (id_akun, rating, komentar) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_akun, $rating, $komentar);
    
    if($stmt->execute()) {
        // Berhasil
        echo "<script>
                alert('Terima kasih! Ulasan Anda telah tersimpan.');
                window.location.href = 'ulasan.php';
              </script>";
    } else {
        // Gagal
        echo "<script>
                alert('Gagal menyimpan ulasan. Silakan coba lagi.');
                window.location.href = 'ulasan.php';
              </script>";
    }
    
    $stmt->close();
    $conn->close();
    
} else {
    // Jika tidak ada submit, redirect ke halaman ulasan
    header("Location: ulasan.php");
    exit;
}
?>