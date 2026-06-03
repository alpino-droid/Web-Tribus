<?php
session_start();
session_unset();
session_destroy();

// Hapus cookie jika ada
setcookie('user_session', '', time() - 3600, '/');

header("Location: page_login/Login/wilayah.php");
exit;
?>