<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/perpusuzi/config/koneksi.php';

if (!isset($_SESSION['login'])) {
    exit("Akses ditolak.");
}

$tgl_awal  = mysqli_real_escape_string($conn, $_GET['tgl_awal']);
$tgl_akhir = mysqli_real_escape_string($conn, $_GET['tgl_akhir']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Rekap Laporan Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; font-size: 12px; margin: 30px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        h2 { margin-bottom: 5px; text-transform: uppercase; }
        hr { border: 1px solid #000; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #444; padding: 8px; text-align: left; }
        th { bg-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 11px; }
        .total-row { font-weight: bold; background-color: #fafafa; }
    </style>
</head>
<body>

    <div class="text-center">
        <h2>PERPUSUZI - PERPUSTAKAAN DIGITAL Modular</h2>
        <p style="margin: 0;">Laporan Sirkulasi Riwayat Transaksi Peminjaman Buku</p>
        <p style="margin: 5px 0 0 0; font-size: 11px; color: #555;">Periode: <b><?= date('d/m/Y', strtotime($tgl_awal)); ?></b> s/d <b><?= date('d/m/Y', strtotime($tgl_akhir)); ?></b></p>
    </div>
    <hr>

    <table>
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th>Kode Pinjam</th>
                <th>Nama Anggota</th>
                <th style="text-align: center;">Total Jdl</th>
                <th style="text-align: center;">Total Qty</th>
                <th style="text-align: center;">Tgl Pinjam</th>
                <th style="text-align: center;">Batas Kembali</th>
                <th style="text-align: right;">Total Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $g_qty = 0;
            $g_denda = 0;

            $query = mysqli_query($conn, "
                SELECT p.*, a.nama_anggota, COUNT(dp.id_buku) as total_judul, SUM(dp.qty) as total_qty, SUM(dp.denda) as total_denda
                FROM peminjaman p
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
                WHERE p.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'
                GROUP BY p.id_peminjaman
                ORDER BY p.tgl_pinjam ASC
            ");

            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) {
                    $g_qty += $row['total_qty'];
                    $g_denda += $row['total_denda'];
                    echo "<tr>
                            <td style='text-align:center;'>".$no++."</td>
                            <td>".$row['kode_pinjam']."</td>
                            <td>".htmlspecialchars($row['nama_anggota'])."</td>
                            <td style='text-align:center;'>".$row['total_judul']."</td>
                            <td style='text-align:center;'>".$row['total_qty']." unit</td>
                            <td style='text-align:center;'>".date('d/m/Y', strtotime($row['tgl_pinjam']))."</td>
                            <td style='text-align:center;'>".date('d/m/Y', strtotime($row['tgl_kembali']))."</td>
                            <td class='text-right'>Rp ".number_format($row['total_denda'], 0, ',', '.')."</td>
                          </tr>";
                }
                echo "<tr class='total-row'>
                        <td colspan='4' class='text-right'>GRAND TOTAL:</td>
                        <td style='text-align:center;'>".$g_qty." Unit</td>
                        <td colspan='2'></td>
                        <td class='text-right'>Rp ".number_format($g_denda, 0, ',', '.')."</td>
                      </tr>";
            } else {
                echo "<tr><td colspan='8' style='text-align:center;'>Tidak ada transaksi.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 200px;">
        <p>Sukaluyu, <?= date('d M Y'); ?></p>
        <p style="margin-top: 60px; font-weight: bold; border-bottom: 1px solid #000; padding-bottom: 2px;">Pustakawan Utama</p>
        <p style="margin-top: 2px; color: #555; font-size: 10px;">Sistem Perpusuzi</p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>