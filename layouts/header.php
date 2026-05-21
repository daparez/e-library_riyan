<?php
// Mengaktifkan Output Buffering untuk menahan output liar penyebab error header
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghubungkan koneksi menggunakan path absolut root
require_once $_SERVER['DOCUMENT_ROOT'] . '/perpusriyan/config/koneksi.php';

// Proteksi halaman: Jika belum login, paksa pindah ke halaman login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: /perpusriyan/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan - Perpus Riyan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased h-screen overflow-hidden selection:bg-indigo-500 selection:text-white">
    <div class="flex h-screen w-full overflow-hidden">