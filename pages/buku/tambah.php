<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

$sukses = false;
$gagal = false;

// Ambil semua data kategori untuk opsi pilihan di form
$kategori_res = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $id_kategori = $_POST['id_kategori'] ? (int)$_POST['id_kategori'] : 'NULL';
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $stok = (int)$_POST['stok'];

    $query = "INSERT INTO buku (id_kategori, judul, penulis, penerbit, tahun_terbit, stok) 
              VALUES ($id_kategori, '$judul', '$penulis', '$penerbit', '$tahun_terbit', $stok)";
    
    if (mysqli_query($conn, $query)) {
        $sukses = true;
    } else {
        $gagal = "Gagal menyimpan data buku.";
    }
}
?>

<div class="mb-6">
    <a href="index.php" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1 mb-2">
        ⬅️ Kembali ke Daftar
    </a>
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Buku Baru</h1>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 max-w-3xl">
    <form action="" method="POST" class="space-y-5">
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Buku <span class="text-rose-500">*</span></label>
            <input type="text" name="judul" required autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Masukkan judul buku lengkap">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori Buku</label>
                <select name="id_kategori" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                    <option value="">-- Pilih Kategori --</option>
                    <?php while($kat = mysqli_fetch_assoc($kategori_res)): ?>
                        <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jumlah Stok <span class="text-rose-500">*</span></label>
                <input type="number" name="stok" min="0" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="0">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penulis</label>
                <input type="text" name="penulis" autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Nama penulis">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penerbit</label>
                <input type="text" name="penerbit" autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Nama penerbit">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" min="1900" max="2100" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Contoh: 2024">
            </div>
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="index.php" class="px-5 py-2.5 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-xl text-xs transition">
                Batal
            </a>
            <button type="submit" name="simpan" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs shadow-md shadow-indigo-600/10 transition cursor-pointer">
                Simpan Buku
            </button>
        </div>
    </form>
</div>

<?php if ($sukses) : ?>
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Buku baru ditambahkan.', confirmButtonColor: '#4f46e5' }).then(() => { window.location.href = 'index.php'; });
    </script>
<?php endif; ?>

<?php include '../../layouts/footer.php'; ?>