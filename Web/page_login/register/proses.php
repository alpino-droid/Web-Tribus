<?php
    include '../../koneksi.php';

if(isset($_POST['submit'])) {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $level = "user";

    $cek = $conn->prepare("SELECT * FROM akun WHERE email = ?");
    $cek->bind_param("s", $email);
    $cek->execute();
    $result = $cek->get_result();
    if($result->num_rows > 0) {
        echo "Email Sudah Terdaftar";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO akun (email, username, password, level) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $email, $username, $hash, $level);
        if($stmt->execute()) {
            header("Location: ../Login/wilayah.php ");
            exit();
        }
    }

}
?>