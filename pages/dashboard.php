<?php 
include '../layouts/header.php'; 
include '../layouts/sidebar.php'; 

// 1. QUERY HITUNG STATISTIK DINAMIS FROM DATABASE

// A. Hitung Total Anggota
$query_anggota = mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota");
$data_anggota  = mysqli_fetch_assoc($query_anggota);
$total_anggota = $data_anggota['total'];

// B. Hitung Total Stok Buku di Perpustakaan
$query_buku = mysqli_query($conn, "SELECT SUM(stok) as total FROM buku");
$data_buku  = mysqli_fetch_assoc($query_buku);
$total_buku = $data_buku['total'] ? $data_buku['total'] : 0;

// C. Hitung Jumlah Buku yang Sedang Berada di Luar (Dipinjam)
$query_pinjam = mysqli_query($conn, "SELECT SUM(qty - qty_dikembalikan) as total FROM detail_peminjaman WHERE status_kembali != 'Kembali'");
$data_pinjam  = mysqli_fetch_assoc($query_pinjam);
$total_pinjam = $data_pinjam['total'] ? $data_pinjam['total'] : 0;

// D. Hitung Total Kas Denda yang Sudah Terkumpul
$query_denda = mysqli_query($conn, "SELECT SUM(denda) as total FROM detail_peminjaman");
$data_denda  = mysqli_fetch_assoc($query_denda);
$total_denda = $data_denda['total'] ? $data_denda['total'] : 0;
?>

<?php if (isset($_SESSION['success'])): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: '<?= $_SESSION['success']; ?>',
            icon: 'success',
            confirmButtonColor: '#2563eb',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-950 to-slate-950 p-8 rounded-3xl shadow-inner -m-8">
    
    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-white tracking-wide">Ringkasan Data Perpustakaan</h2>
        <p class="text-blue-300 text-xs mt-1">Pantau statistik sirkulasi dan aktivitas buku secara real-time</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between hover:bg-white/15 hover:-translate-y-1 transition-all duration-300 shadow-lg shadow-blue-950/50 group">
            <div>
                <div class="text-xs font-bold text-blue-300 uppercase tracking-wider">Total Anggota</div>
                <div class="text-3xl font-black text-white mt-2"><?= $total_anggota; ?></div>
                <p class="text-[11px] text-blue-200/60 mt-1">Siswa & Guru terdaftar</p>
            </div>
            <div class="p-4 bg-blue-500/20 text-blue-300 rounded-2xl text-2xl group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                👥
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between hover:bg-white/15 hover:-translate-y-1 transition-all duration-300 shadow-lg shadow-blue-950/50 group">
            <div>
                <div class="text-xs font-bold text-blue-300 uppercase tracking-wider">Katalog Buku</div>
                <div class="text-3xl font-black text-white mt-2"><?= $total_buku; ?> <span class="text-xs text-slate-400 font-normal">Eks</span></div>
                <p class="text-[11px] text-blue-200/60 mt-1">Judul buku terinventaris</p>
            </div>
            <div class="p-4 bg-indigo-500/20 text-indigo-300 rounded-2xl text-2xl group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                📚
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between hover:bg-white/15 hover:-translate-y-1 transition-all duration-300 shadow-lg shadow-blue-950/50 group">
            <div>
                <div class="text-xs font-bold text-blue-300 uppercase tracking-wider">Aktif Dipinjam</div>
                <div class="text-3xl font-black text-white mt-2"><?= $total_pinjam; ?> <span class="text-xs text-slate-400 font-normal">Eks</span></div>
                <p class="text-[11px] text-blue-200/60 mt-1">Sirkulasi buku di luar</p>
            </div>
            <div class="p-4 bg-amber-500/20 text-amber-300 rounded-2xl text-2xl group-hover:bg-amber-500 group-hover:text-white transition-all duration-300">
                🔄
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between hover:bg-white/15 hover:-translate-y-1 transition-all duration-300 shadow-lg shadow-blue-950/50 group">
            <div>
                <div class="text-xs font-bold text-blue-300 uppercase tracking-wider">Kas Denda</div>
                <div class="text-2xl font-black text-rose-400 mt-2">Rp <?= number_format($total_denda, 0, ',', '.'); ?></div>
                <p class="text-[11px] text-blue-200/60 mt-1">Keterlambatan kembali</p>
            </div>
            <div class="p-4 bg-rose-500/20 text-rose-300 rounded-2xl text-2xl group-hover:bg-rose-600 group-hover:text-white transition-all duration-300">
                💰
            </div>
        </div>

    </div>

    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-8 rounded-3xl shadow-xl shadow-blue-950/50 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute right-20 bottom-0 w-32 h-32 bg-blue-400/20 rounded-full blur-xl pointer-events-none"></div>

        <div class="max-w-3xl relative z-10 text-white">
            <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-white/10">Sistem Berjalan Aktif</span>
            <h3 class="text-xl font-extrabold mt-3 mb-2">Halo, <?= isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Pustakawan'; ?>! Selamat Bekerja.</h3>
            <p class="text-blue-100 leading-relaxed text-sm opacity-90">
                Selamat datang kembali di panel administrasi utama **Perpusuzi**. Semua modul operasi kini didukung penuh oleh aksen warna biru pekat eksklusif. Gunakan fungsionalitas menu navigasi di baris samping kiri untuk memasukkan data transaksi baru.
            </p>
        </div>
    </div>

</div>

<?php 
include '../layouts/footer.php'; 
?>