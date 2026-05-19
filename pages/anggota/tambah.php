<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// Membuat Kode Anggota Otomatis (Format: AGT001)
$query_code = mysqli_query($conn, "SELECT max(kode_anggota) as max_code FROM anggota");
$data_code  = mysqli_fetch_assoc($query_code);
$code_lama  = $data_code['max_code'];
$urutan     = (int) substr($code_lama, 3, 3);
$urutan++;
$kode_otomatis = "AGT" . sprintf("%03s", $urutan);

if (isset($_POST['simpan'])) {
    $kode_anggota  = $_POST['kode_anggota'];
    $nama_anggota  = mysqli_real_escape_string($conn, trim($_POST['nama_anggota']));
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $telepon       = mysqli_real_escape_string($conn, trim($_POST['telepon']));
    $alamat        = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    
    if (!empty($nama_anggota)) {
        $insert = mysqli_query($conn, "INSERT INTO anggota (kode_anggota, nama_anggota, jenis_kelamin, telepon, alamat) VALUES ('$kode_anggota', '$nama_anggota', '$jenis_kelamin', '$telepon', '$alamat')");
        if ($insert) {
            $_SESSION['success'] = "Anggota baru '$nama_anggota' berhasil terdaftar!";
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            $error = "Gagal mendaftarkan data anggota.";
        }
    } else {
        $error = "Nama anggota tidak boleh kosong!";
    }
}
?>

<div class="mb-6">
    <h2 class="text-xl font-extrabold text-white tracking-wide">Tambah Anggota Baru</h2>
    <p class="text-blue-200/70 text-xs mt-0.5">Daftarkan member pembaca perpustakaan baru</p>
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
                <input type="text" name="kode_anggota" value="<?= $kode_otomatis; ?>" readonly
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-blue-400 font-bold focus:outline-none cursor-not-allowed">
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="nama_anggota" required autocomplete="off" placeholder="Nama lengkap pendaftar"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="w-full px-4 py-2.5 text-sm bg-slate-800 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Nomor Telepon</label>
                <input type="number" name="telepon" required placeholder="Contoh: 081234xxxx"
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300">
            </div>
        </div>

        <div>
            <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Alamat Domisili</label>
            <textarea name="alamat" required rows="3" placeholder="Alamat lengkap tempat tinggal..."
                      class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300"></textarea>
        </div>
        
        <div class="flex gap-3 pt-2">
            <button type="submit" name="simpan" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-5 rounded-xl transition shadow-md shadow-blue-600/20 hover:-translate-y-0.5">
                Daftarkan Anggota
            </button>
            <a href="index.php" class="bg-white/5 hover:bg-white/10 text-slate-300 font-semibold text-xs py-2.5 px-5 rounded-xl transition border border-white/5">
                Kembali
            </a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php'; ?>