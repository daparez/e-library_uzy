<aside class="w-64 bg-gradient-to-b from-slate-900 via-blue-950 to-slate-950 text-white flex flex-col justify-between hidden md:flex flex-shrink-0 border-r border-blue-900/40 h-screen sticky top-0">
    <div class="p-6 overflow-y-auto flex-1">
        <div class="flex items-center gap-3 border-b border-slate-800/60 pb-6 mb-6">
            <div class="bg-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-black tracking-widest text-white uppercase">Perpusuzi</h1>
                <p class="text-[10px] text-blue-400 font-medium tracking-wider">LIBRARY SYSTEM V1.0</p>
            </div>
        </div>

        <nav class="space-y-1.5">
            <a href="/perpusuzi/pages/dashboard.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all duration-300 hover:bg-white/10 text-slate-300 hover:text-white font-medium hover:translate-x-1 group">
                <span class="transition-transform group-hover:scale-110">🏠</span> Dashboard
            </a>
            <a href="/perpusuzi/pages/anggota/index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all duration-300 hover:bg-white/10 text-slate-300 hover:text-white font-medium hover:translate-x-1 group">
                <span class="transition-transform group-hover:scale-110">👥</span> Data Anggota
            </a>
            <a href="/perpusuzi/pages/buku/index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all duration-300 hover:bg-white/10 text-slate-300 hover:text-white font-medium hover:translate-x-1 group">
                <span class="transition-transform group-hover:scale-110">📚</span> Data Buku
            </a>
            <a href="/perpusuzi/pages/kategori/index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all duration-300 hover:bg-white/10 text-slate-300 hover:text-white font-medium hover:translate-x-1 group">
                <span class="transition-transform group-hover:scale-110">🏷️</span> Kategori Buku
            </a>
            <a href="/perpusuzi/pages/peminjaman/index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all duration-300 hover:bg-white/10 text-slate-300 hover:text-white font-medium hover:translate-x-1 group">
                <span class="transition-transform group-hover:scale-110">🔄</span> Transaksi Pinjam
            </a>
            <a href="/perpusuzi/pages/laporan/index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all duration-300 hover:bg-white/10 text-slate-300 hover:text-white font-medium hover:translate-x-1 group">
                <span class="transition-transform group-hover:scale-110">📊</span> Laporan
            </a>
        </nav>
    </div>
    
    <div class="p-4 border-t border-slate-800/60 bg-slate-950/40">
        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-3 rounded-2xl mb-2">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center font-bold text-white text-sm uppercase shadow-md shadow-blue-600/30 flex-shrink-0">
                    <?= isset($_SESSION['nama_lengkap']) ? strtoupper(substr($_SESSION['nama_lengkap'], 0, 2)) : 'US'; ?>
                </div>
                <div class="truncate">
                    <p class="text-[11px] text-slate-400 font-medium">Pustakawan</p>
                    <p class="font-semibold text-white text-sm truncate"><?= isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'User'; ?></p>
                </div>
            </div>
        </div>
<button id="btn-logout"
           class="block w-full text-center bg-red-500/10 hover:bg-red-600 text-red-400 hover:text-white font-semibold py-2.5 px-3 rounded-xl transition-all duration-300 text-xs border border-red-500/20 hover:border-red-600 shadow-sm cursor-pointer">
            Keluar Aplikasi
        </button>
    </div>
</aside>

<div class="flex-1 flex flex-col min-h-screen bg-gradient-to-br from-blue-900 via-blue-950 to-slate-950 text-white">
    <header class="bg-slate-900/40 backdrop-blur-md border-b border-white/5 px-8 py-4 flex items-center justify-between sticky top-0 z-10 flex-shrink-0">
        <h2 class="text-sm font-bold text-blue-400 tracking-wider uppercase">Sistem Manajemen Berkas</h2>
        <div class="text-xs font-semibold text-slate-300 bg-white/5 px-4 py-2 rounded-xl border border-white/10 flex items-center gap-2 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Sesi: <span class="text-blue-400 font-bold"><?= isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?></span>
        </div>
    </header>
    
    <main class="p-8 max-w-[1600px] w-full mx-auto flex-1">

    <script>
    document.getElementById('btn-logout').addEventListener('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Sesi kerja Anda sebagai pustakawan akan diakhiri.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Warna merah (bg-red-500)
            cancelButtonColor: '#64748b',  // Warna abu-abu (bg-slate-500)
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Alihkan lokasi ke file proses logout
                window.location.href = "../auth/logout.php";
            }
        });
    });
</script>