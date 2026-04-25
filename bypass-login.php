<?php
session_start();
$_SESSION['id_user'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['nama'] = 'Admin';
$_SESSION['nip'] = '-';
$_SESSION['admin'] = 1;
header("Location: admin.php");
die();
?>

