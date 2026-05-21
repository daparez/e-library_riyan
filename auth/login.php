<?php
// 1. Aktifkan output buffering untuk menahan output liar pembawa eror redirect
ob_start();

// 2. Gunakan path absolut root agar aman memanggil koneksi database
require_once $_SERVER['DOCUMENT_ROOT'] . '/perpusriyan/config/koneksi.php';

// Memulai session secara global jika belum berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah terlanjur login, langsung lempar ke halaman dashboard
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: /perpusriyan/pages/dashboard.php");
    exit;
}

$error_swal = false;

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Ambil data user berdasarkan username yang diinput
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password dengan hash yang ada di database
        if (password_verify($password, $row['password'])) {
            // Daftarkan data ke session server
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_petugas'] = $row['nama_petugas'];
            $_SESSION['role'] = $row['role'];

            // Lemparkan petugas ke dashboard utama proyek
            header("Location: /perpusriyan/pages/dashboard.php");
            exit;
        }
    }
    // Jika tidak masuk ke kondisi di atas, set flag eror true
    $error_swal = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpus Riyan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-900 via-indigo-950 to-slate-950 flex items-center justify-center h-screen p-4 overflow-hidden relative">
    
    <div class="absolute w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl -top-12 -left-12"></div>
    <div class="absolute w-80 h-80 bg-violet-500/10 rounded-full blur-3xl -bottom-12 -right-12"></div>

    <div class="bg-white/5 backdrop-blur-xl p-8 rounded-3xl border border-white/10 w-full max-w-md shadow-2xl shadow-black/40">
        <div class="text-center mb-8">
            <div class="h-12 w-12 bg-gradient-to-tr from-indigo-500 to-violet-500 rounded-2xl flex items-center justify-center mx-auto shadow-lg shadow-indigo-500/20 mb-4">
                <span class="text-white font-bold text-xl">R</span>
            </div>
            <h2 class="text-2xl font-bold text-white tracking-wide">Selamat Datang</h2>
            <p class="text-slate-400 text-xs mt-1">Silakan masuk untuk mengelola dashboard perpustakaan</p>
        </div>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Username</label>
                <input type="text" name="username" required autocomplete="off" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition duration-200 placeholder:text-slate-500" placeholder="Masukkan username">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition duration-200 placeholder:text-slate-500" placeholder="••••••••">
            </div>
            <button type="submit" name="login" class="w-full py-3 bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-600/30 transition duration-200 cursor-pointer text-sm tracking-wide mt-2">
                Sign In
            </button>
        </form>
    </div>

    <?php if ($error_swal): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Masuk',
            text: 'Username atau password salah / tidak terdaftar!',
            confirmButtonColor: '#4f46e5',
            customClass: { popup: 'rounded-2xl' }
        });
    </script>
    <?php endif; ?>
</body>
</html>