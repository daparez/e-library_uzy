<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/perpusuzi/config/koneksi.php';

if (!isset($_SESSION['login']) || !isset($_GET['id'])) {
    exit("Akses ditolak.");
}

$id_peminjaman = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil Informasi Utama Peminjaman
$query_head = mysqli_query($conn, "
    SELECT p.*, a.kode_anggota, a.nama_anggota, a.telepon, a.alamat, u.nama_lengkap as staf
    FROM peminjaman p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    JOIN users u ON p.id_user = u.id_user
    WHERE p.id_peminjaman = '$id_peminjaman'
");
$transaksi = mysqli_fetch_assoc($query_head);

if(!$transaksi) exit("Data transaksi tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Peminjaman - <?= $transaksi['kode_pinjam']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #000; font-size: 12px; margin: 20px; width: 600px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .border-bottom { border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 5px 0; text-align: left; }
        th { border-bottom: 1px solid #000; }
        .footer-note { margin-top: 30px; text-align: center; font-size: 11px; font-style: italic; }
    </style>
</head>
<body>

    <div class="text-center bold" style="font-size: 15px;">NOTA BUKTI PEMINJAMAN BUKU</div>
    <div class="text-center bold">PERPUSUZI DIGITAL LIBRARY</div>
    <div class="border-bottom text-center" style="font-size: 10px;">Jl. Raya Sukaluyu, Jawa Barat</div>

    <table style="margin-bottom: 10px;">
        <tr>
            <td style="width: 110px;">Kode Transaksi</td><td>: <span class="bold"><?= $transaksi['kode_pinjam']; ?></span></td>
            <td style="width: 90px;">Tgl Pinjam</td><td>: <?= date('d/m/Y', strtotime($transaksi['tgl_pinjam'])); ?></td>
        </tr>
        <tr>
            <td>Kode Anggota</td><td>: <?= $transaksi['kode_anggota']; ?></td>
            <td>Batas Kembali</td><td class="bold" style="color:red;">: <?= date('d/m/Y', strtotime($transaksi['tgl_kembali'])); ?></td>
        </tr>
        <tr>
            <td>Nama Anggota</td><td colspan="3">: <?= htmlspecialchars($transaksi['nama_anggota']); ?> (<?= $transaksi['telepon']; ?>)</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Judul Koleksi Buku</th>
                <th style="text-align: center; width: 60px;">Qty</th>
                <th style="text-align: center; width: 100px;">Status</th>
                <th style="text-align: right; width: 100px;">Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sub_qty = 0;
            $sub_denda = 0;
            $query_dtl = mysqli_query($conn, "
                SELECT dp.*, b.judul 
                FROM detail_peminjaman dp 
                JOIN buku b ON dp.id_buku = b.id_buku 
                WHERE dp.id_peminjaman = '$id_peminjaman'
            ");
            while($item = mysqli_fetch_assoc($query_dtl)) {
                $sub_qty += $item['qty'];
                $sub_denda += $item['denda'];
                
                $status_txt = 'Dipinjam';
                if($item['status_kembali'] == 'Sebagian') $status_txt = 'Sbg Kembali';
                if($item['status_kembali'] == 'Kembali') $status_txt = 'Lunas';

                echo "<tr>
                        <td>".htmlspecialchars($item['judul'])."</td>
                        <td style='text-align:center;'>".$item['qty']." unit</td>
                        <td style='text-align:center;'>".$status_txt."</td>
                        <td class='text-right'>Rp ".number_format($item['denda'], 0, ',', '.')."</td>
                      </tr>";
            }
            ?>
            <tr style="border-top: 1px solid #000; font-weight: bold;">
                <td>TOTAL AKUMULASI:</td>
                <td style="text-align: center;"><?= $sub_qty; ?> Unit</td>
                <td></td>
                <td class="text-right">Rp <?= number_format($sub_denda, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="border-bottom" style="margin-top: 15px;"></div>

    <table style="margin-top: 15px;">
        <tr>
            <td style="text-align: center; width: 50%;">
                Peminjam,<br><br><br><br>
                ( .................... )
            </td>
            <td style="text-align: center; width: 50%;">
                Pustakawan,<br><br><br><br>
                ( <span class="bold"><?= htmlspecialchars($transaksi['staf']); ?></span> )
            </td>
        </tr>
    </table>

    <div class="footer-note">
        "Harap kembalikan buku tepat waktu sebelum batas akhir untuk menghindari denda keterlambatan Rp 1.000 / hari per eksemplar."<br>
        Terima Kasih Atas Kunjungan Anda.
    </div>

    <script>
        window.print();
    </script>
</body>
</html>