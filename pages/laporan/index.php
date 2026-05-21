<?php 
// 1. Memuat layout header utama (menginisialisasi database & session)
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// AMAN: Fungsi pembantu untuk membersihkan string agar tidak merusak baris perintah JavaScript onclick
function text_siap_js($teks) {
    if (empty($teks)) return '-';
    $teks = str_replace(array("\r", "\n"), '', $teks);
    return htmlspecialchars(addslashes($teks), ENT_QUOTES, 'UTF-8');
}

// Tarif denda per hari keterlambatan (Ubah nominal ini sesuai kebutuhan perpustakaan)
$tarif_denda_per_hari = 1000; 

// Inisialisasi variabel filter pencarian tanggal
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';

// Query Utama Penarikan Data Sirkulasi Laporan Seluruh Riwayat
$query = "SELECT p.*, a.nama_anggota, a.nim_nik, u.nama_petugas,
          GROUP_CONCAT(CONCAT(b.judul, ' (', dp.jumlah, 'x)') SEPARATOR ', ') as daftar_buku
          FROM peminjaman p
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota
          LEFT JOIN users u ON p.id_user = u.id_user
          LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
          LEFT JOIN buku b ON dp.id_buku = b.id_buku";

// Menerapkan filter rentang tanggal jika dipilih oleh petugas
if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $query .= " WHERE p.tanggal_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

$query .= " GROUP BY p.id_peminjaman ORDER BY p.id_peminjaman DESC";
$result = mysqli_query($conn, $query);
?>

<style>
    @media print {
        aside, header, .no-print, #btn-logout { display: none !important; }
        main { padding: 0 !important; margin: 0 !important; width: 100% !important; }
        .print-area { border: none !important; box-shadow: none !important; }
    }
</style>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 no-print">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan Sirkulasi</h1>
        <p class="text-sm text-slate-500 mt-1">Cetak, filter, dan lihat rincian detail seluruh riwayat sirkulasi perpustakaan.</p>
    </div>
    <div>
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-sm transition duration-200 cursor-pointer">
            🖨️ Cetak Laporan
        </button>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 no-print shadow-xs">
    <form method="GET" action="" class="flex flex-col sm:flex-row items-end gap-4">
        <div class="w-full sm:w-auto">
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Dari Tanggal</label>
            <input type="date" name="tgl_mulai" value="<?= $tgl_mulai; ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-indigo-500 transition">
        </div>
        <div class="w-full sm:w-auto">
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Sampai Tanggal</label>
            <input type="date" name="tgl_selesai" value="<?= $tgl_selesai; ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-indigo-500 transition">
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                🔍 Filter
            </button>
            <?php if (!empty($tgl_mulai)) : ?>
                <a href="index.php" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition text-center">
                    🔄 Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden print-area">
    <div class="hidden print:block text-center my-6 border-b-2 border-slate-800 pb-4">
        <h2 class="text-xl font-bold text-slate-900">LAPORAN SIRKULASI PERPUSTAKAAN</h2>
        <h1 class="text-2xl font-black text-indigo-600 tracking-wider mt-1">PERPUS RIYAN</h1>
        <p class="text-xs text-slate-500 mt-2">Periode: <?= (!empty($tgl_mulai)) ? date('d/m/Y', strtotime($tgl_mulai)).' s/d '.date('d/m/Y', strtotime($tgl_selesai)) : 'Semua Riwayat sirkulasi'; ?></p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-4 px-6 text-center w-16">No</th>
                    <th class="py-4 px-6">Nama Peminjam</th>
                    <th class="py-4 px-6 text-center">Tgl Pinjam</th>
                    <th class="py-4 px-6 text-center">Batas Kembali</th>
                    <th class="py-4 px-6 text-center">Status</th>
                    <th class="py-4 px-6 text-center">Denda</th>
                    <th class="py-4 px-6 text-center w-28 no-print">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                <?php if (mysqli_num_rows($result) > 0) : ?>
                    <?php 
                    $no = 1; 
                    while ($row = mysqli_fetch_assoc($result)) : 
                        // --- LOGIKA HITUNG DENDA: KUNCI MATI MESKI STATUS SELESAI/KEMBALI ---
                        $tgl_kembali = new DateTime($row['tanggal_kembali']);
                        $tgl_sekarang = new DateTime(date('Y-m-d'));
                        
                        $denda = 0;
                        if ($tgl_sekarang > $tgl_kembali) {
                            $selisih = $tgl_sekarang->diff($tgl_kembali);
                            $denda = $selisih->days * $tarif_denda_per_hari;
                        }
                    ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-6 text-center font-medium text-slate-400"><?= $no++; ?></td>
                            <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($row['nama_anggota']); ?></td>
                            <td class="py-4 px-6 text-center text-slate-500"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td class="py-4 px-6 text-center text-slate-500"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border <?= $row['status'] == 'Dipinjam' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'; ?>">
                                    <?= $row['status']; ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center font-bold <?= $denda > 0 ? 'text-rose-600' : 'text-slate-400'; ?>">
                                <?= $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : 'Rp 0'; ?>
                            </td>
                            <td class="py-4 px-6 text-center no-print">
                                <?php 
                                $daftar_buku_js = text_siap_js($row['daftar_buku']);
                                $nama_anggota_js = text_siap_js($row['nama_anggota']);
                                $nama_petugas_js = text_siap_js($row['nama_petugas'] ?: 'Sistem');
                                ?>
                                <button onclick="openModal('<?= $nama_anggota_js; ?>', '<?= htmlspecialchars($row['nim_nik']); ?>', '<?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?>', '<?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?>', '<?= $row['status']; ?>', '<?= $daftar_buku_js; ?>', '<?= $nama_petugas_js; ?>')" class="px-3 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg text-xs font-semibold border border-indigo-100 transition cursor-pointer">
                                    👁️ Lihat
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-sm text-slate-400 font-medium">Tidak ada data laporan sirkulasi ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center z-50 hidden no-print">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
            <h3 class="text-base font-bold text-slate-900">Rincian Sirkulasi Transaksi</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">✕</button>
        </div>
        
        <div class="space-y-4 text-sm">
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Identitas Peminjam</p>
                <p class="font-bold text-slate-900 mt-0.5" id="modalNama">-</p>
                <p class="text-xs text-slate-500" id="modalNim">-</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tanggal Pinjam</span>
                    <span class="font-medium text-slate-700" id="modalTglPinjam">-</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Batas Kembali</span>
                    <span class="font-medium text-slate-700" id="modalTglKembali">-</span>
                </div>
            </div>

            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Daftar Item Buku</span>
                <div class="bg-indigo-50/50 border border-indigo-100/60 p-3 rounded-xl text-xs text-indigo-950 font-medium leading-relaxed animate-none" id="modalBuku">
                    -
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 text-xs">
                <div>
                    <span class="text-slate-400 block">Status Sirkulasi:</span>
                    <span class="font-bold" id="modalStatus">-</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Petugas Lapangan:</span>
                    <span class="font-semibold text-slate-700" id="modalPetugas">-</span>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button onclick="closeModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-xs transition cursor-pointer">
                Tutup Detail
            </button>
        </div>
    </div>
</div>

<script>
    function openModal(nama, nim, tglPinjam, tglKembali, status, buku, petugas) {
        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalNim').textContent = "NIM/NIK: " + nim;
        document.getElementById('modalTglPinjam').textContent = tglPinjam;
        document.getElementById('modalTglKembali').textContent = tglKembali;
        document.getElementById('modalStatus').textContent = status;
        document.getElementById('modalPetugas').textContent = petugas;
        
        // Memformat daftar koma judul buku menjadi list bullet ke bawah yang rapi
        if (buku && buku !== '-') {
            const formatBuku = buku.split(', ').map(item => `<div>• ${item}</div>`).join('');
            document.getElementById('modalBuku').innerHTML = formatBuku;
        } else {
            document.getElementById('modalBuku').innerHTML = '<div>Tidak ada data buku.</div>';
        }

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
    }

    function closeModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
    }
</script>

<?php include '../../layouts/footer.php'; ?>