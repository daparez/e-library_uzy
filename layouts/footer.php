</main>
    
    <footer class="border-t border-white/5 bg-slate-950/10 p-4 text-center text-xs text-slate-500 mt-auto">
        &copy; <?= date('Y'); ?> Perpusuzi - Aplikasi Manajemen Perpustakaan Modular Native.
    </footer>
</div> </div> <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const logoutBtn = document.getElementById('btn-logout');
    if(logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Sesi kerja Anda sebagai pustakawan akan diakhiri.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                background: '#1e293b',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/perpusuzi/auth/logout.php";
                }
            });
        });
    }
</script>

<?php if (isset($_SESSION['success'])) : ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: 'Berhasil!',
                text: '<?= $_SESSION['success']; ?>',
                icon: 'success',
                confirmButtonColor: '#2563eb',
                background: '#1e293b',
                color: '#fff'
            });
        });
    </script>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])) : ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: 'Gagal!',
                text: '<?= $_SESSION['error']; ?>',
                icon: 'error',
                confirmButtonColor: '#ef4444',
                background: '#1e293b',
                color: '#fff'
            });
        });
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

</body>
</html>