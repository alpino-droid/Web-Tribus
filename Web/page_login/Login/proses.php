<?php
session_start();
include '../../koneksi.php';

if(isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM akun WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    if($data) {
        if(password_verify($pass, $data['password'])) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['email'] = $email;
            $_SESSION['level'] = $data['level'];
            $_SESSION['id_akun'] = $data['id'];
            if($data['level'] == "admin") {
                header("Location: ../../../page_atmin/halaman/atmin/index.php");
                exit();
            } else if($data['level'] == "user") {
                header("Location: ../../landing_page/landing-page.php");
                exit();
            }
        } else {
            echo "Password salah";
        }
    } else {
        echo "Email tidak ditemukan";
    }


}
?>