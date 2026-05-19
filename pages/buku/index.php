<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// Proses Hapus Data Buku
if (isset($_GET['id_hapus'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['id_hapus']);
    $query_hapus = mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id_buku'");
    
    if ($query_hapus) {
        $_SESSION['success'] = "Buku berhasil dihapus dari katalog!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data buku: " . mysqli_error($conn);
    }
    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-extrabold text-white tracking-wide">Katalog Buku</h2>
        <p class="text-blue-200/70 text-xs mt-0.5">Kelola koleksi komplit dan stok buku perpustakaan</p>
    </div>
    <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-4 rounded-xl transition-all duration-300 shadow-lg shadow-blue-600/20 flex items-center gap-2 hover:-translate-y-0.5">
        <span>➕</span> Tambah Buku
    </a>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-2xl border border-white/10 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 text-blue-300 font-bold text-[11px] uppercase tracking-wider border-b border-white/10">
                    <th class="py-4 px-6 w-16 text-center">No</th>
                    <th class="py-4 px-6">Judul Buku</th>
                    <th class="py-4 px-6">Kategori</th>
                    <th class="py-4 px-6">Penulis</th>
                    <th class="py-4 px-6">Penerbit</th>
                    <th class="py-4 px-4 text-center w-20">Tahun</th>
                    <th class="py-4 px-4 text-center w-20">Stok</th>
                    <th class="py-4 px-6 w-36 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/5 font-medium text-slate-200">
                <?php
                $no = 1;
                // Menggunakan LEFT JOIN agar buku tetap muncul meskipun kategorinya sempat terhapus
                $query = mysqli_query($conn, "SELECT buku.*, kategori.nama_kategori 
                                             FROM buku 
                                             LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                                             ORDER BY buku.judul ASC");
                if (mysqli_num_rows($query) > 0) :
                    while ($row = mysqli_fetch_assoc($query)) :
                ?>
                    <tr class="hover:bg-white/5 transition duration-200">
                        <td class="py-4 px-6 text-center text-blue-300/50 font-normal"><?= $no++; ?></td>
                        <td class="py-4 px-6 text-white font-semibold max-w-xs truncate"><?= htmlspecialchars($row['judul']); ?></td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 bg-blue-500/10 border border-blue-500/20 rounded-lg text-blue-300 text-xs">
                                <?= $row['nama_kategori'] ? htmlspecialchars($row['nama_kategori']) : 'Tanpa Kategori'; ?>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-slate-300"><?= htmlspecialchars($row['penulis']); ?></td>
                        <td class="py-4 px-6 text-slate-400"><?= htmlspecialchars($row['penerbit']); ?></td>
                        <td class="py-4 px-4 text-center text-slate-300"><?= $row['tahun_terbit']; ?></td>
                        <td class="py-4 px-4 text-center">
                            <span class="<?= $row['stok'] > 0 ? 'text-emerald-400' : 'text-rose-400 font-bold'; ?>">
                                <?= $row['stok']; ?>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="edit.php?id=<?= $row['id_buku']; ?>" class="p-2 bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 rounded-lg transition" title="Edit">
                                    📝
                                </a>
                                <button data-id="<?= $row['id_buku']; ?>" data-judul="<?= htmlspecialchars($row['judul']); ?>" class="btn-hapus p-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 rounded-lg transition cursor-pointer" title="Hapus">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <tr>
                        <td colspan="8" class="py-8 text-center text-blue-300/40 font-normal text-xs">Belum ada koleksi buku di katalog.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const judul = this.getAttribute('data-judul');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Buku "${judul}" akan dihapus dari katalog permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#1e293b',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `index.php?id_hapus=${id}`;
                }
            });
        });
    });
</script>