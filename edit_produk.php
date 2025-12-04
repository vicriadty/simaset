<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if (!$data) {
        header("Location: produk.php?pesan=notfound");
        exit();
    }
} else {
    header("Location: produk.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if (!empty($nama_produk) && $harga !== "" && $stok !== "") {
        if (preg_match("/^[a-zA-Z0-9\s\-\.,]+$/", $nama_produk)) {
            if (is_numeric($harga) && is_numeric($stok)) {
                if ($harga >= 0 && $stok >= 0) {
                    $stmt = $koneksi->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
                    $stmt->bind_param("siii", $nama_produk, $harga, $stok, $id);

                    if ($stmt->execute()) {
                        header("Location: produk.php?pesan=update");
                        exit();
                    } else {
                        $error = "Gagal memperbarui data: " . $stmt->error;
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
                <h5 class="m-3 fw-bold"><i class="fas fa-edit me-2"></i>Edit Produk</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form action="" method="POST">
                    <input type="hidden" name="id" value="<?php echo $data['id_produk']; ?>">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($data['nama_produk']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="<?php echo htmlspecialchars($data['harga']); ?>" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" value="<?php echo htmlspecialchars($data['stok']); ?>" min="0" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="produk.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>