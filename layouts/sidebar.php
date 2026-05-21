<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-68 h-full bg-white text-slate-700 flex flex-col border-r border-slate-200 shadow-sm shrink-0">
    <div class="p-6 border-b border-slate-100 flex items-center gap-3">
        <div class="h-9 w-9 bg-gradient-to-tr from-indigo-500 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
            <span class="text-white font-bold text-lg">R</span>
        </div>
        <div>
            <h1 class="text-base font-bold text-slate-900 tracking-wide leading-none">PERPUS RIYAN</h1>
            <span class="text-[11px] text-indigo-600 font-medium">Library System v2.0</span>
        </div>
    </div>

    <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center gap-3">
        <div class="h-8 w-8 bg-indigo-600 rounded-full flex items-center justify-center font-bold text-white text-xs">
            <?= strtoupper(substr($_SESSION['nama_petugas'] ?? 'P', 0, 1)); ?>
        </div>
        <div class="truncate">
            <p class="text-xs font-semibold text-slate-800 truncate leading-tight"><?= $_SESSION['nama_petugas'] ?? 'Petugas'; ?></p>
            <span class="text-[10px] text-slate-500"><?= $_SESSION['role'] ?? 'Staff'; ?></span>
        </div>
    </div>

    <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Utama</p>
        <a href="/perpusriyan/pages/dashboard.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group <?= $current_page == 'dashboard.php' ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'hover:bg-slate-50 hover:text-slate-900' ?>">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">📊</span> Dashboard
        </a>

        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider pt-4 mb-2">Data Master</p>
        <a href="/perpusriyan/pages/anggota/index.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group <?= strpos($_SERVER['PHP_SELF'], '/anggota/') !== false ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'hover:bg-slate-50 hover:text-slate-900' ?>">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">👥</span> Data Anggota
        </a>
        <a href="/perpusriyan/pages/buku/index.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group hover:bg-slate-50 hover:text-slate-900">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">📚</span> Data Buku
        </a>
        <a href="/perpusriyan/pages/kategori/index.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group hover:bg-slate-50 hover:text-slate-900">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">🏷️</span> Kategori Buku
        </a>

        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider pt-4 mb-2">Transaksi</p>
        <a href="/perpusriyan/pages/peminjaman/index.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group hover:bg-slate-50 hover:text-slate-900">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">🔄</span> Transaksi Pinjam
        </a>
        <a href="/perpusriyan/pages/pengembalian/index.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group hover:bg-slate-50 hover:text-slate-900">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">✅</span> Pengembalian
        </a>
        <a href="/perpusriyan/pages/laporan/index.php" class="flex items-center gap-3 py-2.5 px-3 rounded-xl transition-all duration-200 group hover:bg-slate-50 hover:text-slate-900">
            <span class="text-lg opacity-80 group-hover:scale-110 transition-transform">📈</span> Laporan Keluar
        </a>

        <hr class="border-slate-100 my-4">

        <button id="btn-logout" type="button" class="w-full flex items-center gap-3 py-2.5 px-3 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-sm font-semibold rounded-xl transition-all duration-200 cursor-pointer border border-rose-100/50 hover:border-transparent">
            <span class="text-lg">🚪</span> Keluar Sesi
        </button>
    </nav>
</aside>

<div class="flex-1 flex flex-col h-full overflow-y-auto bg-slate-50">
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/60 px-8 py-4 flex justify-between items-center sticky top-0 z-10 shrink-0">
        <div class="text-xs font-medium text-slate-400 bg-slate-50 border border-slate-100 px-3 py-1.5 rounded-lg hidden sm:block">
            📅 Hari ini: <span class="text-slate-600 font-semibold"><?= date('d F Y'); ?></span>
        </div>
        <div class="text-xs text-slate-400 font-medium">Status: <span class="text-emerald-500 font-bold">● Aktif</span></div>
    </header>
    
    <main class="p-8 max-w-7xl w-full mx-auto flex-1">

<script>
    // SweetAlert2 Konfirmasi Keluar Sesi
    document.getElementById('btn-logout').addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin Ingin Keluar?',
            text: "Sesi kerja kamu sebagai petugas akan disudahi.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5', 
            cancelButtonColor: '#f43f5e',  
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-2xl' }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/perpusriyan/auth/logout.php';
            }
        });
    });
</script>