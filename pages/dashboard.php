<?php 
include '../layouts/header.php'; 
include '../layouts/sidebar.php'; 

$total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota"))['total'];
$total_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dipinjam'"))['total'];
?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Ringkasan Sistem</h1>
        <p class="text-sm text-slate-500 mt-1">Status dan aktivitas data perpustakaan terkini.</p>
    </div>
    <div class="flex gap-3">
        <a href="peminjaman/tambah.php" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-indigo-600/10 transition duration-200">
            ➕ Buat Peminjaman Baru
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 h-24 w-24 bg-indigo-50 rounded-bl-full -z-0 opacity-40 group-hover:scale-110 transition-transform"></div>
        <div class="flex items-center justify-between relative z-10">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Koleksi Buku</span>
                <h3 class="text-3xl font-bold text-slate-800 mt-2"><?= $total_buku; ?> <span class="text-xs text-slate-400 font-normal">Judul</span></h3>
            </div>
            <div class="h-12 w-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl font-bold">
                📚
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 h-24 w-24 bg-emerald-50 rounded-bl-full -z-0 opacity-40 group-hover:scale-110 transition-transform"></div>
        <div class="flex items-center justify-between relative z-10">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Anggota Aktif</span>
                <h3 class="text-3xl font-bold text-slate-800 mt-2"><?= $total_anggota; ?> <span class="text-xs text-slate-400 font-normal">Orang</span></h3>
            </div>
            <div class="h-12 w-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold">
                👥
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 h-24 w-24 bg-amber-50 rounded-bl-full -z-0 opacity-40 group-hover:scale-110 transition-transform"></div>
        <div class="flex items-center justify-between relative z-10">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sirkulasi Berjalan</span>
                <h3 class="text-3xl font-bold text-slate-800 mt-2"><?= $total_pinjam; ?> <span class="text-xs text-slate-400 font-normal">Transaksi</span></h3>
            </div>
            <div class="h-12 w-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl font-bold">
                🔄
            </div>
        </div>
    </div>
</div>
<?php include '../layouts/footer.php'; ?>