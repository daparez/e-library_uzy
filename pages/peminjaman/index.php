<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-xl font-extrabold text-white tracking-wide">Sirkulasi Transaksi Peminjaman</h2>
        <p class="text-blue-200/70 text-xs mt-0.5">Pantau status peminjaman, batas pengembalian, dan riwayat denda</p>
    </div>
    <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-4 rounded-xl transition-all duration-300 shadow-lg shadow-blue-600/20 flex items-center gap-2 hover:-translate-y-0.5">
        <span>➕</span> Peminjaman Baru
    </a>
</div>

<div class="bg-slate-900/40 backdrop-blur-md rounded-2xl border border-white/10 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 text-blue-300 font-bold text-[11px] uppercase tracking-wider border-b border-white/10">
                    <th class="py-4 px-6 w-16 text-center">No</th>
                    <th class="py-4 px-6">Kode Pinjam</th>
                    <th class="py-4 px-6">Nama Anggota</th>
                    <th class="py-4 px-6">Buku Yang Dipinjam</th>
                    <th class="py-4 px-4 text-center">Tgl Pinjam</th>
                    <th class="py-4 px-4 text-center">Batas Kembali</th>
                    <th class="py-4 px-6 text-center">Status</th>
                    <th class="py-4 px-6 w-24 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/5 font-medium text-slate-200">
                <?php
                $no = 1;
                
                // Query kompleks untuk menyatukan multi-buku per transaksi menggunakan GROUP_CONCAT
                // Serta mengecek apakah masih ada buku yang berstatus 'Dipinjam' di detail transaksi
                $query_transaksi = "
                    SELECT 
                        p.id_peminjaman,
                        p.kode_pinjam,
                        p.tgl_pinjam,
                        p.tgl_kembali,
                        a.nama_anggota,
                        GROUP_CONCAT(b.judul SEPARATOR ' || ') as daftar_buku,
                        SUM(CASE WHEN dp.status_kembali = 'Dipinjam' THEN 1 ELSE 0 END) as belum_kembali
                    FROM peminjaman p
                    JOIN anggota a ON p.id_anggota = a.id_anggota
                    JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
                    JOIN buku b ON dp.id_buku = b.id_buku
                    GROUP BY p.id_peminjaman
                    ORDER BY p.id_peminjaman DESC
                ";
                
                $result = mysqli_query($conn, $query_transaksi);
                
                if (mysqli_num_rows($result) > 0) :
                    while ($row = mysqli_fetch_assoc($result)) :
                        // Menentukan status transaksi global berdasarkan status item buku di dalamnya
                        $is_complete = ($row['belum_kembali'] == 0);
                ?>
                    <tr class="hover:bg-white/5 transition duration-200">
                        <td class="py-4 px-6 text-center text-blue-300/50 font-normal"><?= $no++; ?></td>
                        <td class="py-4 px-6 text-blue-400 font-bold tracking-wider"><?= $row['kode_pinjam']; ?></td>
                        <td class="py-4 px-6 text-white font-semibold"><?= htmlspecialchars($row['nama_anggota']); ?></td>
                        <td class="py-4 px-6 text-slate-300 max-w-xs">
                            <div class="truncate" title="<?= htmlspecialchars(str_replace(' || ', ', ', $row['daftar_buku'])); ?>">
                                <?php 
                                $buku_list = explode(' || ', $row['daftar_buku']);
                                if (count($buku_list) > 1) {
                                    echo htmlspecialchars($buku_list[0]) . " <span class='text-blue-400 text-xs font-bold'>(+" . (count($buku_list) - 1) . " Buku)</span>";
                                } else {
                                    echo htmlspecialchars($row['daftar_buku']);
                                }
                                ?>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-slate-300"><?= date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td class="py-4 px-4 text-center text-slate-300"><?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td class="py-4 px-6 text-center">
                            <?php if ($is_complete) : ?>
                                <span class="px-2.5 py-1 bg-emerald-500/10 border border-emerald-500/20 rounded-full text-emerald-400 text-xs font-bold">
                                    Selesai
                                </span>
                            <?php else : ?>
                                <span class="px-2.5 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-bold animate-pulse">
                                    Dipinjam
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="detail.php?id=<?= $row['id_peminjaman']; ?>" 
                               class="inline-flex items-center gap-1.5 py-1.5 px-3 bg-blue-500/10 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/20 rounded-xl transition duration-200 text-xs font-semibold cursor-pointer">
                                🔍 Detail
                            </a>
                        </td>
                    </tr>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <tr>
                        <td colspan="8" class="py-8 text-center text-blue-300/40 font-normal text-xs">Belum ada sirkulasi transaksi peminjaman.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>