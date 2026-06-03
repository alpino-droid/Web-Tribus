<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../../cek.php';
include '../../koneksi.php';

$user_id = $_SESSION['id_akun'];

// Ambil data foto lama
$query_lama = "SELECT foto_profil FROM akun WHERE id = '$user_id'";
$result_lama = mysqli_query($conn, $query_lama);
$data_lama = mysqli_fetch_assoc($result_lama);

if(isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    
    $foto_profil = $data_lama['foto_profil'];
    
    if(isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES["foto_profil"]["name"], PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            
            $new_filename = time() . '_' . uniqid() . '.' . $ext;
            $target_dir = "../upload/foto_profil/";
            $target_file = $target_dir . $new_filename;
            
            if(move_uploaded_file($_FILES["foto_profil"]["tmp_name"], $target_file)) {
                
                $foto_profil = $new_filename;
                
                
                if(!empty($data_lama['foto_profil']) && $data_lama['foto_profil'] != 'image.png') {
                    $old_file = $target_dir . $data_lama['foto_profil'];
                    if(file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
            }
        }
    }

    // ✅ PERBAIKAN: bind_param menggunakan "ssss" untuk string, tapi foto_profil sekarang string
    $stmt = $conn->prepare("UPDATE akun SET username=?, email=?, foto_profil=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $email, $foto_profil, $user_id);
    
    if($stmt->execute()) {
        header("Location: profil.php");
        exit();
    } else {
        echo "Gagal memperbarui profil: " . $stmt->error;
    }
    $stmt->close();
}
?>