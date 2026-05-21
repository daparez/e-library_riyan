<?php
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $query = "DELETE FROM anggota WHERE id_anggota = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data karena berelasi dengan data transaksi!'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>