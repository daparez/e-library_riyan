<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/perpusriyan/config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['login'])) { header("Location: /perpusriyan/auth/login.php"); exit; }

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");
}
header("Location: index.php");
exit;
?>