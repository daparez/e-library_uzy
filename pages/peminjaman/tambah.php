<?php 
include '../../layouts/header.php'; 
include '../../layouts/sidebar.php'; 

// Pastikan session ID User tersedia agar tidak memicu Foreign Key Error
if (!isset($_SESSION['id_user'])) {
    echo "<script>
        alert('Sesi login berakhir atau ID User tidak ditemukan. Silakan login ulang.');
        window.location.href='../../auth/login.php';
    </script>";
    exit;
}

// Pembuatan Kode Pinjam Otomatis (Format: TRX-20260515-001)
$tanggal_sekarang = date('Ymd');
$query_code = mysqli_query($conn, "SELECT max(kode_pinjam) as max_code FROM peminjaman WHERE kode_pinjam LIKE 'TRX-$tanggal_sekarang-%'");
$data_code  = mysqli_fetch_assoc($query_code);
$code_lama  = $data_code['max_code'];

$urutan = 0;
if ($code_lama) {
    // Mengambil 3 digit terakhir dari kode pinjam
    $urutan = (int) substr($code_lama, -3);
}
$urutan++;
$kode_otomatis = "TRX-" . $tanggal_sekarang . "-" . sprintf("%03s", $urutan);

// Proses Simpan Transaksi Peminjaman
if (isset($_POST['simpan_transaksi'])) {
    $kode_pinjam = mysqli_real_escape_string($conn, $_POST['kode_pinjam']);
    $id_anggota  = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $id_user     = $_SESSION['id_user']; // ID Pustakawan dari Session
    $tgl_pinjam  = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $id_buku_arr = $_POST['id_buku']; 
    $qty_arr     = $_POST['qty']; 

    if (!empty($id_anggota) && !empty($id_buku_arr)) {
        
        // Memulai transaksi database agar data konsisten
        mysqli_begin_transaction($conn);

        try {
            // 1. Insert ke Tabel Utama (peminjaman)
            $insert_peminjaman = mysqli_query($conn, "INSERT INTO peminjaman (kode_pinjam, id_anggota, id_user, tgl_pinjam, tgl_kembali) 
                                                      VALUES ('$kode_pinjam', '$id_anggota', '$id_user', '$tgl_pinjam', '$tgl_kembali')");
            
            if (!$insert_peminjaman) {
                throw new Exception("Gagal menyimpan header transaksi: " . mysqli_error($conn));
            }

            $id_peminjaman = mysqli_insert_id($conn);

            // 2. Looping berdasarkan baris buku yang diinput
            for ($i = 0; $i < count($id_buku_arr); $i++) {
                $id_buku = mysqli_real_escape_string($conn, $id_buku_arr[$i]);
                $qty     = (int)$qty_arr[$i];

                if (empty($id_buku) || $qty <= 0) continue;

                // Cek stok buku apakah mencukupi
                $cek_buku = mysqli_query($conn, "SELECT stok, judul FROM buku WHERE id_buku = '$id_buku'");
                $data_buku = mysqli_fetch_assoc($cek_buku);

                if (!$data_buku || $data_buku['stok'] < $qty) {
                    $judul_err = $data_buku ? $data_buku['judul'] : "ID: $id_buku";
                    throw new Exception("Stok untuk buku '$judul_err' tidak mencukupi permintaan ($qty).");
                }

                // 3. Insert ke detail peminjaman
                $insert_detail = mysqli_query($conn, "INSERT INTO detail_peminjaman (id_peminjaman, id_buku, qty, qty_dikembalikan, status_kembali, denda) 
                                                      VALUES ('$id_peminjaman', '$id_buku', $qty, 0, 'Dipinjam', 0)");

                if (!$insert_detail) {
                    throw new Exception("Gagal menyimpan detail buku: " . mysqli_error($conn));
                }

                // 4. Kurangi stok buku
                $update_stok = mysqli_query($conn, "UPDATE buku SET stok = stok - $qty WHERE id_buku = '$id_buku'");
                
                if (!$update_stok) {
                    throw new Exception("Gagal memperbarui stok buku.");
                }
            }

            mysqli_commit($conn);
            $_SESSION['success'] = "Transaksi peminjaman $kode_pinjam berhasil disimpan!";
            echo "<script>window.location.href='index.php';</script>";
            exit;

        } catch (Exception $e) {
            // Batalkan semua query jika ada satu saja yang gagal
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }

    } else {
        $error = "Mohon pilih Anggota dan minimal satu Buku!";
    }
}
?>

<div class="mb-6">
    <h2 class="text-xl font-extrabold text-white tracking-wide">Transaksi Peminjaman Baru (Multi-Qty)</h2>
    <p class="text-blue-200/70 text-xs mt-0.5">Pustakawan Pelayani: <span class="text-blue-400 font-bold"><?= $_SESSION['nama_lengkap']; ?></span></p>
</div>

<form action="" method="POST" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-1 bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 h-fit space-y-4">
            <h3 class="text-sm font-bold text-blue-400 uppercase tracking-wider border-b border-white/5 pb-2">Informasi Transaksi</h3>
            
            <div>
                <label class="block text-blue-300 text-xs font-bold mb-1.5">Kode Transaksi</label>
                <input type="text" name="kode_pinjam" value="<?= $kode_otomatis; ?>" readonly
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-blue-400 font-bold focus:outline-none cursor-not-allowed">
            </div>

            <div>
                <label class="block text-blue-300 text-xs font-bold mb-1.5">Pilih Anggota Peminjam</label>
                <select name="id_anggota" required class="w-full px-4 py-2.5 text-sm bg-slate-800 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Anggota --</option>
                    <?php 
                    $agt_query = mysqli_query($conn, "SELECT id_anggota, kode_anggota, nama_anggota FROM anggota ORDER BY nama_anggota ASC");
                    while($agt = mysqli_fetch_assoc($agt_query)):
                    ?>
                        <option value="<?= $agt['id_anggota']; ?>">[<?= $agt['kode_anggota']; ?>] <?= htmlspecialchars($agt['nama_anggota']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block text-blue-300 text-xs font-bold mb-1.5">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" value="<?= date('Y-m-d'); ?>" required
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-blue-300 text-xs font-bold mb-1.5">Batas Waktu Kembali</label>
                <input type="date" name="tgl_kembali" value="<?= date('Y-m-d', strtotime('+7 days')); ?>" required
                       class="w-full px-4 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="md:col-span-2 bg-slate-900/40 backdrop-blur-md rounded-3xl border border-white/10 shadow-xl p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-white/5 pb-2">
                <h3 class="text-sm font-bold text-blue-400 uppercase tracking-wider">Daftar Buku Yang Dipinjam</h3>
                <button type="button" id="add-row-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-1.5 px-3 rounded-lg transition-all shadow cursor-pointer">
                    ➕ Tambah Baris Buku
                </button>
            </div>

            <?php if (isset($error)): ?>
                <div class="p-3 bg-red-500/10 text-red-400 rounded-xl text-xs font-semibold border border-red-500/20">
                    ⚠️ <?= $error; ?>
                </div>
            <?php endif; ?>

            <div id="book-container" class="space-y-3">
                <div class="flex gap-3 items-center book-row">
                    <div class="flex-1">
                        <select name="id_buku[]" required class="w-full px-4 py-2.5 text-sm bg-slate-800 border border-white/10 rounded-xl text-white focus:outline-none">
                            <option value="">-- Pilih Buku --</option>
                            <?php 
                            $bku_query = mysqli_query($conn, "SELECT id_buku, judul, stok FROM buku ORDER BY judul ASC");
                            while($bku = mysqli_fetch_assoc($bku_query)):
                                $stok_habis = ($bku['stok'] < 1);
                            ?>
                                <option value="<?= $bku['id_buku']; ?>" <?= $stok_habis ? 'disabled class="text-slate-500 bg-slate-900"' : ''; ?>>
                                    <?= htmlspecialchars($bku['judul']); ?> <?= $stok_habis ? '(Stok Habis)' : '(Stok: ' . $bku['stok'] . ')'; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="w-24">
                        <input type="number" name="qty[]" min="1" value="1" required
                               class="w-full px-3 py-2.5 text-sm bg-white/5 border border-white/10 rounded-xl text-center text-white focus:outline-none focus:border-blue-500">
                    </div>
                    <div class="w-12 text-center">
                        <span class="text-slate-500 text-xs select-none">Utama</span>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-white/5">
                <button type="submit" name="simpan_transaksi" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2.5 px-6 rounded-xl transition shadow-md shadow-blue-600/20 hover:-translate-y-0.5 cursor-pointer">
                    Simpan Transaksi Peminjaman
                </button>
                <a href="index.php" class="bg-white/5 hover:bg-white/10 text-slate-300 font-semibold text-xs py-2.5 px-5 rounded-xl transition border border-white/5">
                    Kembali
                </a>
            </div>
        </div>

    </div>
</form>

<?php include '../../layouts/footer.php'; ?>

<script>
    document.getElementById('add-row-btn').addEventListener('click', function() {
        const container = document.getElementById('book-container');
        const firstRow = container.querySelector('.book-row');
        const newRow = firstRow.cloneNode(true);
        
        newRow.querySelector('select').value = "";
        newRow.querySelector('input[type="number"]').value = "1";
        
        const actionCell = newRow.querySelector('.w-12');
        actionCell.innerHTML = `
            <button type="button" class="remove-row-btn p-2 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-lg transition text-sm cursor-pointer" title="Hapus Baris">
                🗑️
            </button>
        `;
        
        container.appendChild(newRow);
        
        newRow.querySelector('.remove-row-btn').addEventListener('click', function() {
            newRow.remove();
        });
    });
</script>