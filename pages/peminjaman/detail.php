<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$id_peminjaman = mysqli_real_escape_string($conn, $_GET['id']);

// Proses Pengembalian Buku Parsial / Penuh
if (isset($_POST['proses_kembali'])) {
    $id_detail    = mysqli_real_escape_string($conn, $_POST['id_detail']);
    $id_buku      = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $qty_kembali  = (int)$_POST['qty_kembali'];
    $denda_input  = (double)$_POST['denda_total'];
    $tgl_sekarang = date('Y-m-d');

    // Ambil info data lama di detail
    $cek_detail = mysqli_query($conn, "SELECT qty, qty_dikembalikan FROM detail_peminjaman WHERE id_detail = '$id_detail'");
    $data_dtl   = mysqli_fetch_assoc($cek_detail);
    
    $total_baru_kembali = $data_dtl['qty_dikembalikan'] + $qty_kembali;
    
    // Tentukan status_kembali baru
    if ($total_baru_kembali >= $data_dtl['qty']) {
        $status_baru = 'Kembali';
    } else {
        $status_baru = 'Sebagian';
    }

    mysqli_begin_transaction($conn);
    try {
        // Update data detail transaksi peminjaman
        $update_detail = mysqli_query($conn, "UPDATE detail_peminjaman SET 
                                                qty_dikembalikan = $total_baru_kembali,
                                                status_kembali = '$status_baru', 
                                                tgl_realisasi_kembali = '$tgl_sekarang',
                                                denda = denda + $denda_input 
                                              WHERE id_detail = '$id_detail'");

        // Kembalikan jumlah stok buku ke katalog sesuai qty yang dipulangkan
        $update_stok = mysqli_query($conn, "UPDATE buku SET stok = stok + $qty_kembali WHERE id_buku = '$id_buku'");

        mysqli_commit($conn);
        $_SESSION['success'] = "Berhasil memproses pengembalian $qty_kembali eksemplar buku!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = "Gagal memproses pengembalian.";
    }
    echo "<script>window.location.href='detail.php?id=$id_peminjaman';</script>";
    exit;
}

// Ambil Informasi Header Transaksi Peminjaman
$query_header = mysqli_query($conn, "
    SELECT p.*, a.kode_anggota, a.nama_anggota, a.telepon, u.nama_lengkap as nama_staf
    FROM peminjaman p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    JOIN users u ON p.id_user = u.id_user
    WHERE p.id_peminjaman = '$id_peminjaman'
");
$transaksi = mysqli_fetch_assoc($query_header);
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-extrabold text-white tracking-wide">Detail Sirkulasi Peminjaman</h2>
        <p class="text-blue-200/70 text-xs mt-0.5">Kelola kuantitas pengembalian buku dan akumulasi denda</p>
    </div>
    <a href="index.php" class="bg-white/5 hover:bg-white/10 text-slate-300 font-semibold text-xs py-2.5 px-4 rounded-xl transition border border-white/5">
        ⬅️ Kembali
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <div class="md:col-span-1 bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 h-fit space-y-4 text-sm">
        <h3 class="text-xs font-bold text-blue-400 uppercase tracking-wider border-b border-white/5 pb-2">Nota Peminjaman</h3>
        <div>
            <p class="text-blue-300/60 text-xs">Kode Transaksi</p>
            <p class="text-blue-400 font-black text-base tracking-wide mt-0.5"><?= $transaksi['kode_pinjam']; ?></p>
        </div>
        <div>
            <p class="text-blue-300/60 text-xs">Nama Anggota</p>
            <p class="text-white font-bold mt-0.5"><?= htmlspecialchars($transaksi['nama_anggota']); ?></p>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-2 border-t border-white/5">
            <div>
                <p class="text-blue-300/60 text-xs">Tgl Pinjam</p>
                <p class="text-white font-medium mt-0.5"><?= date('d M Y', strtotime($transaksi['tgl_pinjam'])); ?></p>
            </div>
            <div>
                <p class="text-blue-300/60 text-xs">Batas Kembali</p>
                <p class="text-rose-400 font-bold mt-0.5"><?= date('d M Y', strtotime($transaksi['tgl_kembali'])); ?></p>
            </div>
        </div>
    </div>

    <div class="md:col-span-2 bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6">
        <h3 class="text-sm font-bold text-blue-400 uppercase tracking-wider border-b border-white/5 pb-3 mb-4">Daftar Buku</h3>
        
        <div class="space-y-4">
            <?php
            $query_detail = mysqli_query($conn, "SELECT dp.*, b.judul, b.penulis FROM detail_peminjaman dp JOIN buku b ON dp.id_buku = b.id_buku WHERE dp.id_peminjaman = '$id_peminjaman'");

            while ($item = mysqli_fetch_assoc($query_detail)) :
                $buku_belum_kembali = $item['qty'] - $item['qty_dikembalikan'];
                $denda_saat_ini = 0;
                $hari_terlambat = 0;

                if ($buku_belum_kembali > 0) {
                    $tgl_kembali_obj = new DateTime($transaksi['tgl_kembali']);
                    $tgl_sekarang_obj = new DateTime(date('Y-m-d'));

                    if ($tgl_sekarang_obj > $tgl_kembali_obj) {
                        $diff = $tgl_sekarang_obj->diff($tgl_kembali_obj);
                        $hari_terlambat = $diff->days;
                        // Denda = Hari Terlambat x Rp 1.000 x Sisa Buku yang Belum Kembali
                        $denda_saat_ini = $hari_terlambat * 1000 * $buku_belum_kembali;
                    }
                }
            ?>
                <div class="bg-white/5 border border-white/5 p-4 rounded-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex-1">
                        <h4 class="text-white font-bold text-sm leading-tight"><?= htmlspecialchars($item['judul']); ?></h4>
                        <p class="text-slate-400 text-xs mt-0.5">Pinjam: <b class="text-blue-300"><?= $item['qty']; ?></b> | Kembali: <b class="text-emerald-400"><?= $item['qty_dikembalikan']; ?></b> | Sisa: <b class="text-amber-400"><?= $buku_belum_kembali; ?></b></p>
                        
                        <div class="flex gap-3 mt-2 text-xs font-semibold">
                            <?php if ($item['status_kembali'] == 'Dipinjam') : ?>
                                <span class="text-amber-400">🔴 Belum Dikembalikan</span>
                            <?php elseif ($item['status_kembali'] == 'Sebagian') : ?>
                                <span class="text-orange-400">🟡 Kembali Sebagian</span>
                            <?php else : ?>
                                <span class="text-emerald-400">✅ Lunas Kembali</span>
                            <?php endif; ?>

                            <?php if ($hari_terlambat > 0 && $buku_belum_kembali > 0) : ?>
                                <span class="text-red-400">⚠️ Terlambat <?= $hari_terlambat; ?> Hari</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 w-full md:w-auto justify-between md:justify-end border-t md:border-none pt-3 md:pt-0 border-white/5">
                        <div class="text-left md:text-right">
                            <p class="text-blue-300/50 text-[10px] uppercase tracking-wider">Estimasi Denda</p>
                            <p class="text-sm font-black text-rose-400">Rp <?= number_format($denda_saat_ini + $item['denda'], 0, ',', '.'); ?></p>
                        </div>

                        <div>
                            <?php if ($buku_belum_kembali > 0) : ?>
                                <button onclick="bukaModalKembali('<?= $item['id_detail']; ?>', '<?= $item['id_buku']; ?>', '<?= htmlspecialchars($item['judul']); ?>', <?= $buku_belum_kembali; ?>, <?= $denda_saat_ini; ?>)"
                                        class="py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition cursor-pointer">
                                    Pulangkan
                                </button>
                            <?php else : ?>
                                <button disabled class="py-2 px-4 bg-white/5 text-slate-500 font-medium text-xs rounded-xl border border-white/5 cursor-not-allowed">Selesai</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div id="modal-kembali" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-slate-900 border border-white/10 rounded-3xl max-w-sm w-full p-6 space-y-4">
        <h3 class="text-white font-bold text-base">Proses Pengembalian</h3>
        <p id="modal-judul-buku" class="text-blue-400 font-medium text-xs"></p>
        
        <form action="" method="POST" class="space-y-4">
            <input type="hidden" name="id_detail" id="modal-id-detail">
            <input type="hidden" name="id_buku" id="modal-id-buku">
            <input type="hidden" name="denda_total" id="modal-denda-total">
            
            <div>
                <label class="block text-slate-400 text-xs font-semibold mb-1">Jumlah Yang Dikembalikan</label>
                <input type="number" name="qty_kembali" id="modal-qty-input" min="1" required
                       class="w-full px-4 py-2 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500">
                <p id="modal-max-info" class="text-[11px] text-slate-500 mt-1"></p>
            </div>

            <div class="bg-white/5 p-3 rounded-xl border border-white/5">
                <p class="text-slate-400 text-[11px]">Denda Keterlambatan Kali Ini:</p>
                <p id="modal-denda-text" class="text-rose-400 font-extrabold text-sm mt-0.5">Rp 0</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" name="proses_kembali" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition cursor-pointer">Simpan</button>
                <button type="button" onclick="tutupModal()" class="flex-1 bg-white/5 text-slate-300 font-bold text-xs py-2.5 rounded-xl transition">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<script>
function bukaModalKembali(idDetail, idBuku, judul, maxQty, denda) {
    document.getElementById('modal-id-detail').value = idDetail;
    document.getElementById('modal-id-buku').value = idBuku;
    document.getElementById('modal-judul-buku').innerText = judul;
    document.getElementById('modal-qty-input').max = maxQty;
    document.getElementById('modal-qty-input').value = maxQty;
    document.getElementById('modal-max-info').innerText = `Maksimal pengembalian: ${maxQty} eksemplar.`;
    document.getElementById('modal-denda-total').value = denda;
    document.getElementById('modal-denda-text').innerText = `Rp ${denda.toLocaleString('id-ID')}`;
    
    document.getElementById('modal-kembali').classList.remove('hidden');
}

function tutupModal() {
    document.getElementById('modal-kembali').classList.add('hidden');
}
</script>