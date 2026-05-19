<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// Proses Hapus Data Anggota
if (isset($_GET['id_hapus'])) {
    $id_anggota = mysqli_real_escape_string($conn, $_GET['id_hapus']);
    $query_hapus = mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota = '$id_anggota'");
    
    if ($query_hapus) {
        $_SESSION['success'] = "Data anggota berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data anggota: " . mysqli_error($conn);
    }
    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-extrabold text-white tracking-wide">Data Anggota</h2>
        <p class="text-blue-200/70 text-xs mt-0.5">Kelola data pembaca (Siswa & Guru) perpustakaan</p>
    </div>
    <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-4 rounded-xl transition-all duration-300 shadow-lg shadow-blue-600/20 flex items-center gap-2 hover:-translate-y-0.5">
        <span>➕</span> Tambah Anggota
    </a>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-2xl border border-white/10 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 text-blue-300 font-bold text-[11px] uppercase tracking-wider border-b border-white/10">
                    <th class="py-4 px-6 w-16 text-center">No</th>
                    <th class="py-4 px-6">Kode Anggota</th>
                    <th class="py-4 px-6">Nama Lengkap</th>
                    <th class="py-4 px-6 text-center">JK</th>
                    <th class="py-4 px-6">Telepon</th>
                    <th class="py-4 px-6">Alamat</th>
                    <th class="py-4 px-6 w-36 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/5 font-medium text-slate-200">
                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM anggota ORDER BY kode_anggota DESC");
                if (mysqli_num_rows($query) > 0) :
                    while ($row = mysqli_fetch_assoc($query)) :
                ?>
                    <tr class="hover:bg-white/5 transition duration-200">
                        <td class="py-4 px-6 text-center text-blue-300/50 font-normal"><?= $no++; ?></td>
                        <td class="py-4 px-6 text-blue-400 font-bold tracking-wider"><?= htmlspecialchars($row['kode_anggota']); ?></td>
                        <td class="py-4 px-6 text-white"><?= htmlspecialchars($row['nama_anggota']); ?></td>
                        <td class="py-4 px-6 text-center"><?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                        <td class="py-4 px-6 text-slate-300"><?= htmlspecialchars($row['telepon']); ?></td>
                        <td class="py-4 px-6 text-slate-400 max-w-xs truncate"><?= htmlspecialchars($row['alamat']); ?></td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="edit.php?id=<?= $row['id_anggota']; ?>" class="p-2 bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 rounded-lg transition" title="Edit">
                                    📝
                                </a>
                                <button data-id="<?= $row['id_anggota']; ?>" data-nama="<?= htmlspecialchars($row['nama_anggota']); ?>" class="btn-hapus p-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 rounded-lg transition cursor-pointer" title="Hapus">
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
                        <td colspan="7" class="py-8 text-center text-blue-300/40 font-normal text-xs">Belum ada data anggota perpustakaan.</td>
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
            const nama = this.getAttribute('data-nama');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Data anggota "${nama}" akan dihapus permanen!`,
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