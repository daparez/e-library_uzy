<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);
$result  = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $id_kategori  = $_POST['id_kategori'] !== "" ? $_POST['id_kategori'] : "NULL";
    $judul        = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $penulis      = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $penerbit     = mysqli_real_escape_string($conn, trim($_POST['penerbit']));
    $tahun_terbit = mysqli_real_escape_string($conn, trim($_POST['tahun_terbit']));
    $stok         = (int)$_POST['stok'];
    
    if (!empty($judul)) {
        $val_kategori = $id_kategori === "NULL" ? "NULL" : "'$id_kategori'";
        $update = mysqli_query($conn, "UPDATE buku SET 
                                        id_kategori = $val_kategori, 
                                        judul = '$judul', 
                                        penulis = '$penulis', 
                                        penerbit = '$penerbit', 
                                        tahun_terbit = '$tahun_terbit', 
                                        stok = $stok 
                                       WHERE id_buku = '$id_buku'");
        if ($update) {
            $_SESSION['success'] = "Katalog buku '$judul' berhasil diperbarui!";
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            $error = "Gagal memperbarui data katalog buku.";
        }
    } else {
        $error = "Judul buku wajib terisi!";
    }
}
?>

<div class="mb-6">
    <h2 class="text-xl font-extrabold text-white tracking-wide">Ubah Data Buku</h2>
    <p class="text-blue-200/70 text-xs mt-0.5">Sesuaikan informasi katalog koleksi buku</p>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 max-w-2xl">
    <?php if (isset($error)): ?>
        <div class="mb-4 p-3 bg-red-500/10 text-red-400 rounded-xl text-xs font-semibold border border-red-500/20">
            ⚠️ <?= $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-5">
        <div>
            <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Judul Buku</label>
            <input type="text" name="judul" required value="<?= htmlspecialchars($data['judul']); ?>"
                   class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Kategori Buku</label>
                <select name="id_kategori" required class="w-full px-4 py-2.5 text-sm bg-slate-800 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all">
                    <option value="">-- Pilih Kategori --</option>
                    <?php 
                    $cat_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                    while($cat = mysqli_fetch_assoc($cat_query)):
                    ?>
                        <option value="<?= $cat['id_kategori']; ?>" <?= $cat['id_kategori'] == $data['id_kategori'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Penulis / Pengarang</label>
                <input type="text" name="penulis" required value="<?= htmlspecialchars($data['penulis']); ?>"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Penerbit</label>
                <input type="text" name="penerbit" required value="<?= htmlspecialchars($data['penerbit']); ?>"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Tahun Terbit</label>
                <input type="number" min="1900" max="<?= date('Y'); ?>" name="tahun_terbit" required value="<?= $data['tahun_terbit']; ?>"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Jumlah Stok</label>
                <input type="number" min="0" name="stok" required value="<?= $data['stok']; ?>"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
        </div>
        
        <div class="flex gap-3 pt-2">
            <button type="submit" name="update" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-5 rounded-xl transition shadow-md shadow-blue-600/20 hover:-translate-y-0.5">
                Perbarui Buku
            </button>
            <a href="index.php" class="bg-white/5 hover:bg-white/10 text-slate-300 font-semibold text-xs py-2.5 px-5 rounded-xl transition border border-white/5">
                Batal
            </a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>