<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// PERBAIKAN: Ditambahkan WHERE p.status = 'Dipinjam' agar yang sudah kembali otomatis hilang dari daftar ini
$query = "SELECT p.*, a.nama_anggota, u.nama_petugas,
          GROUP_CONCAT(CONCAT(b.judul, ' (', dp.jumlah, 'x)') SEPARATOR ', ') as daftar_buku
          FROM peminjaman p
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota
          LEFT JOIN users u ON p.id_user = u.id_user
          LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
          LEFT JOIN buku b ON dp.id_buku = b.id_buku
          WHERE p.status = 'Dipinjam' 
          GROUP BY p.id_peminjaman
          ORDER BY p.id_peminjaman DESC";
$result = mysqli_query($conn, $query);
?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Sirkulasi Peminjaman</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar sirkulasi peminjaman buku multi-item aktif.</p>
    </div>
    <div>
        <a href="tambah.php" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-indigo-600/10 transition duration-200">
            ➕ Transaksi Baru
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-4 px-6 text-center w-16">No</th>
                    <th class="py-4 px-6">Nama Anggota</th>
                    <th class="py-4 px-6">Buku yang Dipinjam</th>
                    <th class="py-4 px-6 text-center">Tanggal Pinjam</th>
                    <th class="py-4 px-6 text-center">Batas Kembali</th>
                    <th class="py-4 px-6 text-center">Status</th>
                    <th class="py-4 px-6">Petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                <?php if (mysqli_num_rows($result) > 0) : ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 text-center font-medium text-slate-400"><?= $no++; ?></td>
                            <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($row['nama_anggota']); ?></td>
                            <td class="py-4 px-6 text-xs text-slate-600 max-w-xs truncate" title="<?= htmlspecialchars($row['daftar_buku']); ?>">
                                <?= htmlspecialchars($row['daftar_buku'] ?: '-'); ?>
                            </td>
                            <td class="py-4 px-6 text-center text-slate-500"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td class="py-4 px-6 text-center text-slate-500"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $row['status'] == 'Dipinjam' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'; ?>">
                                    <?= $row['status']; ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-400"><?= htmlspecialchars($row['nama_petugas'] ?: 'Sistem'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-sm text-slate-400 font-medium">Belum ada sirkulasi peminjaman.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>