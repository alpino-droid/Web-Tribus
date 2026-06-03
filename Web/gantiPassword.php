<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Proses ganti password
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    $errors = [];
    
    // Ambil password dari database
    $query = "SELECT password FROM akun WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    
    // Verifikasi password lama
    if (!password_verify($password_lama, $user['password'])) {
        $errors[] = "Password lama salah!";
    }
    
    // Validasi password baru
    if (strlen($password_baru) < 6) {
        $errors[] = "Password baru minimal 6 karakter!";
    }
    
    if ($password_baru !== $konfirmasi_password) {
        $errors[] = "Konfirmasi password tidak cocok!";
    }
    
    // Update password
    if (empty($errors)) {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $query_update = "UPDATE akun SET password = '$password_hash' WHERE id = $user_id";
        
        if (mysqli_query($conn, $query_update)) {
            $success = "Password berhasil diubah!";
            // Optional: logout setelah ganti password
            // session_destroy();
            // header("Location: login.php");
            // exit;
        } else {
            $errors[] = "Gagal mengubah password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - <?= htmlspecialchars($username) ?></title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .password-card {
            max-width: 500px;
            margin: 50px auto;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .card-body {
            padding: 30px;
            background: white;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: transform 0.3s;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
        }
        .password-strength {
            height: 5px;
            margin-top: 8px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .strength-weak { background: #dc3545; width: 25%; }
        .strength-medium { background: #ffc107; width: 50%; }
        .strength-strong { background: #28a745; width: 75%; }
        .strength-very-strong { background: #20c997; width: 100%; }
        .nav-links {
            text-align: center;
            margin-top: 20px;
        }
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 10px;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="password-card">
            <div class="card-header">
                <i class="fas fa-key fa-3x mb-3"></i>
                <h3>Ganti Password</h3>
                <p class="mb-0">Halo, <?= htmlspecialchars($username) ?>!</p>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $success ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" onsubmit="return validateForm()">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password Lama
                        </label>
                        <input type="password" name="password_lama" id="password_lama" 
                               class="form-control" required placeholder="Masukkan password lama">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-key"></i> Password Baru
                        </label>
                        <input type="password" name="password_baru" id="password_baru" 
                               class="form-control" required placeholder="Minimal 6 karakter"
                               onkeyup="checkStrength()">
                        <div id="strengthBar" class="password-strength"></div>
                        <small class="text-muted">Gunakan kombinasi huruf, angka, dan simbol untuk keamanan</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-check-circle"></i> Konfirmasi Password Baru
                        </label>
                        <input type="password" name="konfirmasi_password" id="konfirmasi_password" 
                               class="form-control" required placeholder="Ulangi password baru">
                        <small id="matchWarning" class="text-danger"></small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-save me-2"></i> Ganti Password
                    </button>
                </form>
                
                <div class="nav-links">
                    <a href="index.php">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                    <a href="profil.php">
                        <i class="fas fa-user"></i> Profil Saya
                    </a>
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
    function checkStrength() {
        var password = document.getElementById('password_baru').value;
        var strengthBar = document.getElementById('strengthBar');
        
        strengthBar.className = 'password-strength';
        
        if (password.length == 0) {
            return;
        }
        
        var strength = 0;
        
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;
        
        if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
        } else if (strength <= 3) {
            strengthBar.classList.add('strength-medium');
        } else if (strength <= 4) {
            strengthBar.classList.add('strength-strong');
        } else {
            strengthBar.classList.add('strength-very-strong');
        }
    }
    
    function validateForm() {
        var passwordBaru = document.getElementById('password_baru').value;
        var konfirmasi = document.getElementById('konfirmasi_password').value;
        
        if (passwordBaru !== konfirmasi) {
            alert('Password baru dan konfirmasi tidak cocok!');
            return false;
        }
        
        if (passwordBaru.length < 6) {
            alert('Password baru minimal 6 karakter!');
            return false;
        }
        
        if (passwordBaru === document.getElementById('password_lama').value) {
            alert('Password baru tidak boleh sama dengan password lama!');
            return false;
        }
        
        return true;
    }
    
    document.getElementById('konfirmasi_password').addEventListener('keyup', function() {
        var passwordBaru = document.getElementById('password_baru').value;
        var konfirmasi = this.value;
        
        if (passwordBaru !== konfirmasi) {
            document.getElementById('matchWarning').innerHTML = '<i class="fas fa-times-circle"></i> Password tidak cocok';
            document.getElementById('matchWarning').style.color = 'red';
        } else {
            document.getElementById('matchWarning').innerHTML = '<i class="fas fa-check-circle text-success"></i> Password cocok';
            document.getElementById('matchWarning').style.color = 'green';
        }
    });
    </script>
</body>
</html>