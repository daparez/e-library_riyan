<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/perpusriyan/config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location: /perpusriyan/auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $query = "DELETE FROM kategori WHERE id_kategori = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus kategori!'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>