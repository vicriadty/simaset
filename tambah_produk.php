<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if (!empty($nama_produk) && $harga !== "" && $stok !== "") {
        if (preg_match("/^[a-zA-Z0-9\s\-\.,]+$/", $nama_produk)) {
            if (is_numeric($harga) && is_numeric($stok)) {
                if ($harga >= 0 && $stok >= 0) {
                    $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
                    $stmt->bind_param("sii", $nama_produk, $harga, $stok);

                    if ($stmt->execute()) {
                        header("Location: produk.php?pesan=sukses");
                        exit();
                    } else {
                        $error = "Gagal menyimpan data: " . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $error = "Harga dan Stok tidak boleh kurang dari 0!";
                }
            } else {
                $error = "Harga dan Stok harus berupa angka!";
            }
        } else {
            $error = "Nama produk mengandung karakter yang tidak diizinkan!";
        }
    } else {
        $error = "Semua kolom wajib diisi!";
    }
}
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="m-3 fw-bold"><i class="fas fa-box-open me-2"></i>Tambah Produk</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form action="" method="POST" onsubmit="konfirmasiSimpan(event)">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" min="0" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="produk.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>