<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_anggota = mysqli_real_escape_string($conn, $_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota = '$id_anggota'");

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama_anggota  = mysqli_real_escape_string($conn, trim($_POST['nama_anggota']));
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $telepon       = mysqli_real_escape_string($conn, trim($_POST['telepon']));
    $alamat        = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    
    if (!empty($nama_anggota)) {
        $update = mysqli_query($conn, "UPDATE anggota SET nama_anggota = '$nama_anggota', jenis_kelamin = '$jenis_kelamin', telepon = '$telepon', alamat = '$alamat' WHERE id_anggota = '$id_anggota'");
        if ($update) {
            $_SESSION['success'] = "Data Anggota '$nama_anggota' berhasil diperbarui!";
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            $error = "Gagal memperbarui data anggota.";
        }
    } else {
        $error = "Nama tidak boleh dikosongkan!";
    }
}
?>

<div class="mb-6">
    <h2 class="text-xl font-extrabold text-white tracking-wide">Ubah Data Anggota</h2>
    <p class="text-blue-200/70 text-xs mt-0.5">Perbarui informasi terdaftar member</p>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 max-w-2xl">
    <?php if (isset($error)): ?>
        <div class="mb-4 p-3 bg-red-500/10 text-red-400 rounded-xl text-xs font-semibold border border-red-500/20">
            ⚠️ <?= $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Kode Anggota</label>
                <input type="text" value="<?= $data['kode_anggota']; ?>" readonly
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-blue-400/60 font-bold focus:outline-none cursor-not-allowed">
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="nama_anggota" required value="<?= htmlspecialchars($data['nama_anggota']); ?>"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="w-full px-4 py-2.5 text-sm bg-slate-800 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all">
                    <option value="L" <?= $data['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="P" <?= $data['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Nomor Telepon</label>
                <input type="number" name="telepon" required value="<?= htmlspecialchars($data['telepon']); ?>"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
        </div>

        <div>
            <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Alamat Domisili</label>
            <textarea name="alamat" required rows="3" class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300"><?= htmlspecialchars($data['alamat']); ?></textarea>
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