<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_kategori = mysqli_real_escape_string($conn, $_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = '$id_kategori'");

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama_kategori = mysqli_real_escape_string($conn, trim($_POST['nama_kategori']));
    
    if (!empty($nama_kategori)) {
        $update = mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = '$id_kategori'");
        if ($update) {
            $_SESSION['success'] = "Kategori berhasil diperbarui menjadi '$nama_kategori'!";
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            $error = "Gagal memperbarui data.";
        }
    } else {
        $error = "Nama kategori tidak boleh kosong!";
    }
}
?>

<div class="mb-6">
    <h2 class="text-xl font-extrabold text-white tracking-wide">Ubah Kategori</h2>
    <p class="text-blue-200/70 text-xs mt-0.5">Perbarui nama klasifikasi buku</p>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 max-w-xl">
    <?php if (isset($error)): ?>
        <div class="mb-4 p-3 bg-red-500/10 text-red-400 rounded-xl text-xs font-semibold border border-red-500/20">
            ⚠️ <?= $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-5">
        <div>
            <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2" for="nama_kategori">Nama Kategori Buku</label>
            <input type="text" name="nama_kategori" id="nama_kategori" required autocomplete="off" 
                   value="<?= htmlspecialchars($data['nama_kategori']); ?>"
                   class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
        </div>
        
        <div class="flex gap-3 pt-2">
            <button type="submit" name="update" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-5 rounded-xl transition shadow-md shadow-blue-600/20 hover:-translate-y-0.5">
                Perbarui Data
            </button>
            <a href="index.php" class="bg-white/5 hover:bg-white/10 text-slate-300 font-semibold text-xs py-2.5 px-5 rounded-xl transition border border-white/5">
                Batal
            </a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>