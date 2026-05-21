<?php 
// 1. WAJIB HEADER DULUAN! Agar ob_start() dan session_start() mengunci halaman sejak awal
include '../../layouts/header.php'; 

// 2. BARU SIDEBAR KEDUA! Karena sidebar butuh membaca session yang dibuat di header
include '../../layouts/sidebar.php'; 

$sukses = false;
$gagal = false;

if (isset($_POST['simpan'])) {
    $nim_nik = mysqli_real_escape_string($conn, $_POST['nim_nik']);
    $nama_anggota = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Cek apakah NIM/NIK sudah terdaftar sebelumnya
    $cek_key = mysqli_query($conn, "SELECT nim_nik FROM anggota WHERE nim_nik = '$nim_nik'");
    if (mysqli_num_rows($cek_key) > 0) {
        $gagal = "NIM / NIK sudah terdaftar di sistem!";
    } else {
        $query = "INSERT INTO anggota (nim_nik, nama_anggota, jenis_kelamin, telepon, alamat) 
                  VALUES ('$nim_nik', '$nama_anggota', '$jenis_kelamin', '$telepon', '$alamat')";
        
        if (mysqli_query($conn, $query)) {
            $sukses = true;
        } else {
            $gagal = "Gagal menyimpan data ke database.";
        }
    }
}
?>

<div class="mb-6">
    <a href="index.php" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1 mb-2">
        ⬅️ Kembali ke Daftar
    </a>
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Anggota Baru</h1>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 max-w-3xl">
    <form action="" method="POST" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">NIM / NIK <span class="text-rose-500">*</span></label>
                <input type="text" name="nim_nik" required autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Contoh: 202401001">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_anggota" required autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Masukkan nama lengkap">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenis Kelamin <span class="text-rose-500">*</span></label>
                <select name="jenis_kelamin" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                    <option value="" disabled selected>Pilih Gender</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">No. Telepon</label>
                <input type="text" name="telepon" autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Contoh: 08123456789">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Lengkap</label>
            <textarea name="alamat" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Tulis alamat rumah..."></textarea>
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="index.php" class="px-5 py-2.5 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-xl text-xs transition">
                Batal
            </a>
            <button type="submit" name="simpan" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs shadow-md shadow-indigo-600/10 transition cursor-pointer">
                Simpan Anggota
            </button>
        </div>
    </form>
</div>

<?php if ($sukses) : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data anggota baru berhasil ditambahkan.',
            confirmButtonColor: '#4f46e5'
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
<?php endif; ?>

<?php if ($gagal) : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: '<?= $gagal; ?>',
            confirmButtonColor: '#4f46e5'
        });
    </script>
<?php endif; ?>

<?php 
// 3. TERAKHIR FOOTER UNTUK MENUTUP TAG HTML
include '../../layouts/footer.php'; 
?>