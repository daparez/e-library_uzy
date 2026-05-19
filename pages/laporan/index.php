<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// Inisialisasi filter tanggal default (Awal bulan ini sampai hari ini)
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
?>

<div class="mb-6">
    <h2 class="text-xl font-extrabold text-white tracking-wide">Laporan Sirkulasi Perpustakaan</h2>
    <p class="text-blue-200/70 text-xs mt-0.5">Rekapitulasi riwayat peminjaman, kuantitas buku, pengembalian, dan denda</p>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 mb-8">
    <form action="" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full">
            <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Dari Tanggal</label>
            <input type="date" name="tgl_awal" value="<?= $tgl_awal; ?>" required
                   class="w-full px-4 py-2 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex-1 w-full">
            <label class="block text-blue-300 text-xs font-bold uppercase tracking-wider mb-2">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" value="<?= $tgl_akhir; ?>" required
                   class="w-full px-4 py-2 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex gap-2 w-full md:w-auto">
            <button type="submit" class="flex-1 md:flex-none bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-5 rounded-xl transition shadow-md shadow-blue-600/20 cursor-pointer">
                🔍 Filter
            </button>
            <a href="cetak_laporan.php?tgl_awal=<?= $tgl_awal; ?>&tgl_akhir=<?= $tgl_akhir; ?>" target="_blank" 
               class="flex-1 md:flex-none bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2.5 px-5 rounded-xl transition shadow-md shadow-emerald-600/20 text-center flex items-center justify-center gap-1.5">
                🖨️ Cetak Rekap
            </a>
        </div>
    </form>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-2xl border border-white/10 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 text-blue-300 font-bold text-[11px] uppercase tracking-wider border-b border-white/10">
                    <th class="py-4 px-6 w-16 text-center">No</th>
                    <th class="py-4 px-6">Kode Pinjam</th>
                    <th class="py-4 px-6">Nama Anggota</th>
                    <th class="py-4 px-6 text-center">Total Judul</th>
                    <th class="py-4 px-6 text-center">Total Qty Buku</th>
                    <th class="py-4 px-4 text-center">Tgl Pinjam</th>
                    <th class="py-4 px-4 text-center">Batas Kembali</th>
                    <th class="py-4 px-6 text-right">Total Denda</th>
                    <th class="py-4 px-6 w-32 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/5 font-medium text-slate-200">
                <?php
                $no = 1;
                $grand_total_qty = 0;
                $grand_total_denda = 0;

                // Query data sirkulasi berdasarkan filter rentang tanggal
                $query_laporan = "
                    SELECT 
                        p.*, a.nama_anggota,
                        COUNT(dp.id_buku) as total_judul,
                        SUM(dp.qty) as total_qty,
                        SUM(dp.denda) as total_denda
                    FROM peminjaman p
                    JOIN anggota a ON p.id_anggota = a.id_anggota
                    JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
                    WHERE p.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'
                    GROUP BY p.id_peminjaman
                    ORDER BY p.tgl_pinjam ASC
                ";
                
                $result = mysqli_query($conn, $query_laporan);
                
                if (mysqli_num_rows($result) > 0) :
                    while ($row = mysqli_fetch_assoc($result)) :
                        $grand_total_qty += $row['total_qty'];
                        $grand_total_denda += $row['total_denda'];
                ?>
                    <tr class="hover:bg-white/5 transition duration-200">
                        <td class="py-4 px-6 text-center text-blue-300/50 font-normal"><?= $no++; ?></td>
                        <td class="py-4 px-6 text-blue-400 font-bold tracking-wider"><?= $row['kode_pinjam']; ?></td>
                        <td class="py-4 px-6 text-white font-semibold"><?= htmlspecialchars($row['nama_anggota']); ?></td>
                        <td class="py-4 px-6 text-center text-slate-300"><?= $row['total_judul']; ?> Judul</td>
                        <td class="py-4 px-6 text-center text-blue-300 font-bold"><?= $row['total_qty']; ?> Eks</td>
                        <td class="py-4 px-4 text-center text-slate-300"><?= date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td class="py-4 px-4 text-center text-slate-300"><?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td class="py-4 px-6 text-right font-bold text-rose-400">Rp <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                        <td class="py-4 px-6 text-center">
                            <a href="cetak_invoice.php?id=<?= $row['id_peminjaman']; ?>" target="_blank"
                               class="inline-flex items-center gap-1 py-1 px-2.5 bg-blue-500/10 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/20 rounded-lg transition duration-200 text-xs font-semibold cursor-pointer">
                                📄 Invoice
                            </a>
                        </td>
                    </tr>
                <?php 
                    endwhile; 
                ?>
                    <tr class="bg-white/5 font-extrabold text-white border-t-2 border-white/10">
                        <td colspan="4" class="py-4 px-6 text-right uppercase tracking-wider text-xs text-blue-300">Grand Total Kuantitas & Denda:</td>
                        <td class="py-4 px-6 text-center text-blue-400 text-base"><?= $grand_total_qty; ?> Eks</td>
                        <td colspan="2"></td>
                        <td class="py-4 px-6 text-right text-rose-400 text-base">Rp <?= number_format($grand_total_denda, 0, ',', '.'); ?></td>
                        <td></td>
                    </tr>
                <?php 
                else: 
                ?>
                    <tr>
                        <td colspan="9" class="py-8 text-center text-blue-300/40 font-normal text-xs">Tidak ditemukan riwayat sirkulasi transaksi pada periode tanggal ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>