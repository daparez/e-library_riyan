<?php 
// Urutan wajib: Header dulu baru Sidebar
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

$sukses = false;
$gagal = false;

// Pastikan ada parameter ID di URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data lama kategori berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = $id");
if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit;
}
$data = mysqli_fetch_assoc($result);

// Proses Update Data
if (isset($_POST['update'])) {
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);

    // Validasi: Cek apakah nama kategori baru sudah dipakai oleh kategori lain
    $cek_kategori = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE nama_kategori = '$nama_kategori' AND id_kategori != $id");
    if (mysqli_num_rows($cek_kategori) > 0) {
        $gagal = "Nama kategori tersebut sudah ada!";
    } else {
        $query = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = $id";
        if (mysqli_query($conn, $query)) {
            $sukses = true;
        } else {
            $gagal = "Gagal memperbarui data ke database.";
        }
    }
}
?>

<div class="mb-6">
    <a href="index.php" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1 mb-2">
        ⬅️ Kembali ke Daftar
    </a>
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Kategori Buku</h1>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 max-w-md">
    <form action="" method="POST" class="space-y-5">
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kategori <span class="text-rose-500">*</span></label>
            <input type="text" name="nama_kategori" value="<?= htmlspecialchars($data['nama_kategori']); ?>" required autocomplete="off" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition" placeholder="Contoh: Sains, Novel, Sejarah">
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="index.php" class="px-5 py-2.5 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-xl text-xs transition">
                Batal
            </a>
            <button type="submit" name="update" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs shadow-md shadow-indigo-600/10 transition cursor-pointer">
                Perbarui Kategori
            </button>
        </div>
    </form>
</div>

<?php if ($sukses) : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Diubah!',
            text: 'Nama kategori telah diperbarui.',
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
            title: 'Gagal',
            text: '<?= $gagal; ?>',
            confirmButtonColor: '#4f46e5'
        });
    </script>
<?php endif; ?>

<?php include '../../layouts/footer.php'; ?>