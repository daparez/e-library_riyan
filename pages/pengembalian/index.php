<?php 
// 1. Aktifkan Output Buffering agar tidak ada error header/redirect
ob_start();

// 2. Memulai session secara aman jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. PANGGIL KONEKSI SECARA LANGSUNG & MANDIRI (Ganti 'perpusriyan' jika nama folder htdocs-mu berbeda)
require_once $_SERVER['DOCUMENT_ROOT'] . '/perpusriyan/config/koneksi.php';

// Cek apakah koneksi ke database berhasil, jika gagal langsung stop program
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$sukses = false;
$gagal = false; 
$tarif_denda_per_hari = 1000; 

// 4. PROSES EKSEKUSI PENGEMBALIAN BUKU
if (isset($_POST['id_peminjaman'])) {
    $id_peminjaman = (int)$_POST['id_peminjaman'];

    // Jalankan database transaction
    mysqli_begin_transaction($conn);
    try {
        // A. Update status transaksi utama menjadi 'Kembali'
        $update_status = mysqli_query($conn, "UPDATE peminjaman SET status = 'Kembali' WHERE id_peminjaman = $id_peminjaman");
        if (!$update_status) {
            throw new Exception("Gagal update tabel peminjaman: " . mysqli_error($conn));
        }

        // B. Ambil daftar buku yang dipinjam dari detail_peminjaman
        $detail_res = mysqli_query($conn, "SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_peminjaman = $id_peminjaman");
        if (!$detail_res) {
            throw new Exception("Gagal membaca tabel detail_peminjaman: " . mysqli_error($conn));
        }

        // C. Kembalikan stok fisik buku ke tabel buku
        while ($dt = mysqli_fetch_assoc($detail_res)) {
            $id_buku = $dt['id_buku'];
            $jumlah = $dt['jumlah'];
            
            $update_stok = mysqli_query($conn, "UPDATE buku SET stok = stok + $jumlah WHERE id_buku = $id_buku");
            if (!$update_stok) {
                throw new Exception("Gagal memulihkan stok buku ID $id_buku: " . mysqli_error($conn));
            }
        }

        // Jika semua kueri di atas berhasil, simpan permanen ke database
        mysqli_commit($conn);
        $sukses = true; 
    } catch (Exception $e) {
        // Batalkan semua kueri jika ada satu saja yang gagal
        mysqli_rollback($conn);
        $gagal = $e->getMessage(); 
    }
}

// 5. AMBIL DATA TRANSAKSI YANG MASIH AKTIF (STATUS = 'Dipinjam')
$query = "SELECT p.*, a.nama_anggota,
          GROUP_CONCAT(CONCAT(b.judul, ' (', dp.jumlah, 'x)') SEPARATOR ', ') as daftar_buku
          FROM peminjaman p
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota
          LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
          LEFT JOIN buku b ON dp.id_buku = b.id_buku
          WHERE p.status = 'Dipinjam'
          GROUP BY p.id_peminjaman
          ORDER BY p.id_peminjaman ASC";
$result = mysqli_query($conn, $query);

// 6. BARU MUAT LAYOUT UTAMA SETELAH LOGIKA backend SELESAI
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 
?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengembalian Buku</h1>
    <p class="text-sm text-slate-500 mt-1">Proses sirkulasi pengembalian buku beserta kalkulasi denda keterlambatan.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-4 px-6 text-center w-16">No</th>
                    <th class="py-4 px-6">Nama Peminjam</th>
                    <th class="py-4 px-6">Buku yang Dipinjam</th>
                    <th class="py-4 px-6 text-center">Batas Kembali</th>
                    <th class="py-4 px-6 text-center">Keterlambatan</th>
                    <th class="py-4 px-6 text-center">Total Denda</th>
                    <th class="py-4 px-6 text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                <?php if (mysqli_num_rows($result) > 0) : ?>
                    <?php 
                    $no = 1; 
                    while ($row = mysqli_fetch_assoc($result)) : 
                        $tgl_kembali = new DateTime($row['tanggal_kembali']);
                        $tgl_sekarang = new DateTime(date('Y-m-d'));
                        
                        $terlambat_hari = 0;
                        $denda = 0;

                        if ($tgl_sekarang > $tgl_kembali) {
                            $selisih = $tgl_sekarang->diff($tgl_kembali);
                            $terlambat_hari = $selisih->days;
                            $denda = $terlambat_hari * $tarif_denda_per_hari;
                        }
                    ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 text-center font-medium text-slate-400"><?= $no++; ?></td>
                            <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($row['nama_anggota']); ?></td>
                            <td class="py-4 px-6 text-xs text-slate-600 max-w-xs truncate" title="<?= htmlspecialchars($row['daftar_buku']); ?>">
                                <?= htmlspecialchars($row['daftar_buku']); ?>
                            </td>
                            <td class="py-4 px-6 text-center font-medium text-slate-500"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                            
                            <td class="py-4 px-6 text-center font-medium">
                                <?php if ($terlambat_hari > 0) : ?>
                                    <span class="text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg text-xs font-bold animate-pulse">
                                        ⚠️ Telat <?= $terlambat_hari; ?> Hari
                                    </span>
                                <?php else : ?>
                                    <span class="text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg text-xs font-medium">
                                        Aman
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="py-4 px-6 text-center font-bold <?= $denda > 0 ? 'text-rose-600' : 'text-slate-400'; ?>">
                                <?= $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : 'Rp 0'; ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <form action="" method="POST" class="form-kembali inline-block">
                                    <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman']; ?>">
                                    <button type="submit" class="px-4 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white text-xs font-bold rounded-xl border border-emerald-200 hover:border-transparent transition cursor-pointer">
                                        ✅ Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-sm text-slate-400 font-medium">Semua buku sudah dikembalikan / tidak ada sirkulasi aktif.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.querySelectorAll('.form-kembali').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const row = this.closest('tr');
            const infoDenda = row.querySelector('td:nth-child(6)').textContent.trim();

            Swal.fire({
                title: 'Proses Pengembalian?',
                text: "Status denda saat ini: " + infoDenda + ". Pastikan denda sudah diselesaikan petugas.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981', 
                cancelButtonColor: '#64748b', 
                confirmButtonText: 'Ya, Selesai',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl' }
            }).then((result) => {
                if (result.isConfirmed) { 
                    this.submit(); 
                }
            });
        });
    });
</script>

<?php if ($sukses) : ?>
    <script>
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil Dikembalikan!', 
            text: 'Stok buku perpustakaan telah dipulihkan.', 
            confirmButtonColor: '#10b981' 
        }).then(() => {
            window.location.href = 'index.php'; 
        });
    </script>
<?php endif; ?>

<?php if ($gagal) : ?>
    <script>
        Swal.fire({ 
            icon: 'error', 
            title: 'Sistem SQL Eror', 
            text: '<?= $gagal; ?>', 
            confirmButtonColor: '#f43f5e' 
        });
    </script>
<?php endif; ?>

<?php include '../../layouts/footer.php'; ?>