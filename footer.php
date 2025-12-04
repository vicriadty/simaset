        </div> <!-- End Page Content Container -->
    </div> <!-- End Page Content Wrapper -->
</div> <!-- End Wrapper -->

<script>
    window.addEventListener('DOMContentLoaded', event => {
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.classList.toggle('sb-sidenav-toggled');
                document.getElementById('wrapper').classList.toggle('toggled');
            });
        }
    });
</script>


<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Helper function untuk delete confirmation
    function konfirmasiHapus(url) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
    }
</script>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "sukses") {
        echo "<script>Swal.fire('Berhasil!', 'Data berhasil disimpan.', 'success');</script>";
    } elseif ($_GET['pesan'] == "update") {
        echo "<script>Swal.fire('Berhasil!', 'Data berhasil diperbarui.', 'success');</script>";
    } elseif ($_GET['pesan'] == "hapus") {
        echo "<script>Swal.fire('Berhasil!', 'Data berhasil dihapus.', 'success');</script>";
    } elseif ($_GET['pesan'] == "gagal") {
        echo "<script>Swal.fire('Gagal!', 'Terjadi kesalahan saat memproses data.', 'error');</script>";
    } elseif ($_GET['pesan'] == "notfound") {
        echo "<script>Swal.fire('Error!', 'Data tidak ditemukan!', 'error');</script>";
    }
}
?>

</body>
</html>
