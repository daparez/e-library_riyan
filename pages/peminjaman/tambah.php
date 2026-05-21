<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

$sukses = false;
$gagal = false;

// Tarik data Anggota & Buku (yang ada stok)
$anggota_res = mysqli_query($conn, "SELECT id_anggota, nim_nik, nama_anggota FROM anggota ORDER BY nama_anggota ASC");
$buku_res = mysqli_query($conn, "SELECT id_buku, judul, stok FROM buku WHERE stok > 0 ORDER BY judul ASC");

// Masukkan data ke array untuk mempermudah pemanggilan di Javascript
$list_buku = [];
while($b = mysqli_fetch_assoc($buku_res)) { $list_buku[] = $b; }

if (isset($_POST['proses_pinjam'])) {
    $id_anggota = (int)$_POST['id_anggota'];
    $id_user = (int)$_SESSION['id_user'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    
    $id_buku_arr = $_POST['id_buku'];
    $jumlah_arr = $_POST['jumlah'];

    if (!empty($id_buku_arr)) {
        // Mulai Database Transaction agar aman jika di tengah jalan ada stok yang kurang
        mysqli_begin_transaction($conn);

        try {
            // 1. Simpan ke induk peminjaman
            $query_induk = "INSERT INTO peminjaman (id_anggota, id_user, tanggal_pinjam, tanggal_kembali, status) 
                            VALUES ($id_anggota, $id_user, '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
            mysqli_query($conn, $query_induk);
            $id_peminjaman = mysqli_insert_id($conn);

            // 2. Loop simpan ke detail_peminjaman & kurangi stok buku
            foreach ($id_buku_arr as $index => $id_buku) {
                $id_buku = (int)$id_buku;
                $jumlah = (int)$jumlah_arr[$index];

                // Cek ketersediaan stok fisik riil saat ini
                $check_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT judul, stok FROM buku WHERE id_buku = $id_buku"));
                if ($check_stok['stok'] < $jumlah) {
                    throw new Exception("Stok buku '" . $check_stok['judul'] . "' tidak mencukupi! Sisa stok: " . $check_stok['stok']);
                }

                // Masukkan data detail
                mysqli_query($conn, "INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) VALUES ($id_peminjaman, $id_buku, $jumlah)");
                // Potong stok buku
                mysqli_query($conn, "UPDATE buku SET stok = stok - $jumlah WHERE id_buku = $id_buku");
            }

            // Jika semua query sukses tanpa lempar eksepsi, permanenkan datanya
            mysqli_commit($conn);
            $sukses = true;
        } catch (Exception $e) {
            // Batalkan semua query jika terjadi error di tengah jalan
            mysqli_rollback($conn);
            $gagal = $e->getMessage();
        }
    } else {
        $gagal = "Pilih minimal 1 judul buku terlebih dahulu!";
    }
}
?>

<div class="mb-6">
    <a href="index.php" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1 mb-2">
        ⬅️ Kembali ke Sirkulasi
    </a>
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Buat Transaksi Peminjaman</h1>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 max-w-4xl">
    <form action="" method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 border-b border-slate-100 pb-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Peminjam (Anggota) <span class="text-rose-500">*</span></label>
                <select name="id_anggota" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                    <option value="" disabled selected>-- Pilih Anggota --</option>
                    <?php mysqli_data_seek($anggota_res, 0); while($agt = mysqli_fetch_assoc($anggota_res)): ?>
                        <option value="<?= $agt['id_anggota']; ?>"><?= htmlspecialchars($agt['nim_nik']); ?> - <?= htmlspecialchars($agt['nama_anggota']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d'); ?>" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Batas Pengembalian</label>
                <input type="date" name="tanggal_kembali" value="<?= date('Y-m-d', strtotime('+7 days')); ?>" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Daftar Buku yang Dipinjam</h3>
                <button type="button" id="add-row" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition cursor-pointer">
                    ➕ Tambah Baris Buku
                </button>
            </div>

            <div id="wrapper-buku" class="space-y-3">
                <div class="flex items-center gap-3 item-buku-row">
                    <div class="flex-1">
                        <select name="id_buku[]" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                            <option value="" disabled selected>-- Pilih Judul Buku --</option>
                            <?php foreach($list_buku as $b): ?>
                                <option value="<?= $b['id_buku']; ?>">📚 <?= htmlspecialchars($b['judul']); ?> (Tersedia: <?= $b['stok']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="w-28">
                        <input type="number" name="jumlah[]" min="1" value="1" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Qty">
                    </div>
                    <div class="w-12 text-center">
                        <button type="button" class="btn-remove-row text-rose-500 hover:text-rose-700 text-lg font-bold cursor-pointer hidden">✕</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
            <a href="index.php" class="px-5 py-2.5 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-xl text-xs transition">Batal</a>
            <button type="submit" name="proses_pinjam" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs shadow-md shadow-indigo-600/10 transition cursor-pointer">Proses Transaksi</button>
        </div>
    </form>
</div>

<script>
    const wrapper = document.getElementById('wrapper-buku');
    const addBtn = document.getElementById('add-row');

    addBtn.addEventListener('click', () => {
        const firstRow = document.querySelector('.item-buku-row');
        const clone = firstRow.cloneNode(true);
        
        // Reset isi input baris klon baru
        clone.querySelector('select').value = "";
        clone.querySelector('input').value = "1";
        
        // Tampilkan tombol hapus baris silang kecil pada baris baru
        const removeBtn = clone.querySelector('.btn-remove-row');
        removeBtn.classList.remove('hidden');
        
        removeBtn.addEventListener('click', function() {
            this.closest('.item-buku-row').remove();
        });

        wrapper.appendChild(clone);
    });
</script>

<?php if ($sukses) : ?>
    <script>
        Swal.fire({ icon: 'success', title: 'Transaksi Berhasil!', text: 'Sirkulasi data peminjaman berhasil disimpan.', confirmButtonColor: '#4f46e5' }).then(() => { window.location.href = 'index.php'; });
    </script>
<?php endif; ?>

<?php if ($gagal) : ?>
    <script>
        Swal.fire({ icon: 'error', title: 'Transaksi Gagal', text: '<?= $gagal; ?>', confirmButtonColor: '#4f46e5' });
    </script>
<?php endif; ?>

<?php include '../../layouts/footer.php'; ?>