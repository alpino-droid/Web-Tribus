<?php
session_set_cookie_params(0);
session_start();

if(!isset($_SESSION['username']) && !isset($_SESSION['email'])) {
    header("Location: ../Page_login/Login/wilayah.php");
    exit();
}


if(!isset($_SESSION['id_akun'])) {
    header("Location: ../Page_login/Login/wilayah.php");
    exit();
}


if(isset($level_akses)) {
    if($_SESSION['level'] != $level_akses) {
        echo "Akses ditolak.";
        exit();
    }
}
?>