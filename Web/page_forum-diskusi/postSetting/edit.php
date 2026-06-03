<?php
session_start();
include '../../koneksi.php'; // Sesuaikan dengan file koneksi Anda

// Cek apakah user sudah login
if(!isset($_SESSION['id_akun'])) {
    header("Location: ../login.php");
    exit();
}

$id_posting = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;
$id_akun = $_SESSION['id_akun'];

if(!$id_posting) {
    header("Location: ../page_forum-diskusi/");
    exit();
}

// Cek apakah postingan milik user
$checkQuery = "SELECT * FROM posting WHERE id = '$id_posting'";
$checkResult = mysqli_query($conn, $checkQuery);
$postingData = mysqli_fetch_assoc($checkResult);

if(!$postingData) {
    echo "<script>alert('Postingan tidak ditemukan!'); window.location.href='../page_forum-diskusi/';</script>";
    exit();
}

if($postingData['id_akun'] != $id_akun && $_SESSION['role'] != 'admin') {
    echo "<script>alert('Anda tidak memiliki izin untuk mengedit postingan ini!'); window.location.href='../page_forum-diskusi/';</script>";
    exit();
}

// Proses update data
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    
    // Handle upload gambar baru
    $gambar = $postingData['gambar']; // Gunakan gambar lama sebagai default
    
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../upload/posting/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Hapus gambar lama jika ada
        if(!empty($postingData['gambar']) && file_exists("../" . $postingData['gambar'])) {
            unlink("../" . $postingData['gambar']);
        }
        
        if(move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $gambar = "upload/posting/" . $new_filename;
        }
    }
    
    // Hapus gambar jika dicentang
    if(isset($_POST['hapus_gambar']) && $_POST['hapus_gambar'] == '1') {
        if(!empty($postingData['gambar']) && file_exists("../" . $postingData['gambar'])) {
            unlink("../" . $postingData['gambar']);
        }
        $gambar = '';
    }
    
    $updateQuery = "UPDATE posting SET 
                    judul = '$judul',
                    isi = '$isi',
                    gambar = '$gambar'
                    WHERE id = '$id_posting'";
    
    if(mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Postingan berhasil diupdate!'); window.location.href='../page_forum-diskusi/';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate postingan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Postingan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        .current-image {
            margin: 10px 0;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .current-image img {
            max-width: 200px;
            border-radius: 5px;
        }
        .checkbox-group {
            margin: 10px 0;
        }
        .checkbox-group label {
            display: inline;
            font-weight: normal;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background-color: #45a049;
        }
        .cancel-btn {
            background-color: #cccccc;
            margin-left: 10px;
        }
        .cancel-btn:hover {
            background-color: #bbbbbb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Postingan</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" value="<?php echo htmlspecialchars($postingData['judul']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Isi Postingan</label>
                <textarea name="isi" required><?php echo htmlspecialchars($postingData['isi']); ?></textarea>
            </div>
            
            <?php if(!empty($postingData['gambar'])): ?>
            <div class="current-image">
                <label>Gambar Saat Ini</label><br>
                <img src="../<?php echo $postingData['gambar']; ?>" alt="Gambar Postingan">
                <div class="checkbox-group">
                    <input type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar">
                    <label for="hapus_gambar">Hapus gambar ini</label>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" accept="image/*">
                <small style="color: #666;">Biarkan kosong jika tidak ingin mengubah gambar</small>
            </div>
            
            <div>
                <button type="submit">Simpan Perubahan</button>
                <a href="../page_forum-diskusi/">
                    <button type="button" class="cancel-btn">Batal</button>
                </a>
            </div>
        </form>
    </div>
</body>
</html>