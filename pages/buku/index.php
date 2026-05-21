<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// Query JOIN untuk mengambil nama kategori buku
$query = "SELECT buku.*, kategori.nama_kategori 
          FROM buku 
          LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori 
          ORDER BY buku.id_buku DESC";
$result = mysqli_query($conn, $query);
?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Koleksi Buku</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola informasi buku dan ketersediaan stok perpustakaan.</p>
    </div>
    <div>
        <a href="tambah.php" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-indigo-600/10 transition duration-200">
            ➕ Tambah Buku
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-4 px-6 text-center w-16">No</th>
                    <th class="py-4 px-6">Judul Buku</th>
                    <th class="py-4 px-6">Kategori</th>
                    <th class="py-4 px-6">Penulis / Penerbit</th>
                    <th class="py-4 px-6 text-center">Tahun</th>
                    <th class="py-4 px-6 text-center w-24">Stok</th>
                    <th class="py-4 px-6 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                <?php if (mysqli_num_rows($result) > 0) : ?>
                    <?php 
                    $no = 1; 
                    while ($row = mysqli_fetch_assoc($result)) : 
                    ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 text-center font-medium text-slate-400"><?= $no++; ?></td>
                            <td class="py-4 px-6 font-semibold text-slate-900">
                                <?= htmlspecialchars($row['judul']); ?>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                    <?= htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori'); ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-600">
                                <p><?= htmlspecialchars($row['penulis'] ?: '-'); ?></p>
                                <p class="text-xs text-slate-400"><?= htmlspecialchars($row['penerbit'] ?: '-'); ?></p>
                            </td>
                            <td class="py-4 px-6 text-center text-slate-500"><?= $row['tahun_terbit'] ?: '-'; ?></td>
                            <td class="py-4 px-6 text-center">
                                <span class="font-bold <?= $row['stok'] > 0 ? 'text-emerald-600' : 'text-rose-600' ?>">
                                    <?= $row['stok']; ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="edit.php?id=<?= $row['id_buku']; ?>" class="p-1.5 bg-amber-50 hover:bg-amber-500 text-amber-600 hover:text-white rounded-lg transition duration-150">
                                        📝
                                    </a>
                                    <a href="hapus.php?id=<?= $row['id_buku']; ?>" class="btn-hapus p-1.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white rounded-lg transition duration-150">
                                        🗑️
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-sm text-slate-400 font-medium">Belum ada data koleksi buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');

            Swal.fire({
                title: 'Hapus Data Buku?',
                text: "Data buku yang terhapus akan memutus riwayat detail peminjaman lama!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f43f5e', 
                cancelButtonColor: '#64748b',  
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
</script>

<?php include '../../layouts/footer.php'; ?>