</main>
</div> </div> </body>
</html>

<?php if ($sukses) : ?>
    <script>
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil Dikembalikan!', 
            text: 'Stok buku perpustakaan telah dipulihkan.', 
            confirmButtonColor: '#10b981' 
        }).then(() => {
            window.location.href = 'index.php'; 
        });
    </script>
<?php endif; ?>

<?php if ($gagal) : ?>
    <script>
        Swal.fire({ 
            icon: 'error', 
            title: 'Sistem SQL Eror', 
            text: '<?= $gagal; ?>', 
            confirmButtonColor: '#f43f5e' 
        });
    </script>
<?php endif; ?>