<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $koneksi->prepare("SELECT * FROM pengguna WHERE id_pengguna = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if (!$data) {
        header("Location: pengguna.php?pesan=notfound");
        exit();
    }
} else {
    header("Location: pengguna.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    if (!empty($nama) && !empty($email)) {
        if (preg_match("/^[a-zA-Z0-9\s\-\.,]+$/", $nama)) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $stmt = $koneksi->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
                $stmt->bind_param("ssi", $nama, $email, $id);

                try {
                    if ($stmt->execute()) {
                        header("Location: pengguna.php?pesan=update");
                        exit();
                    }
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() == 1062) { // Duplicate entry
                        $error = "Email sudah terdaftar! Silakan gunakan email lain.";
                    } else {
                        $error = "Gagal memperbarui data: " . $e->getMessage();
                    }
                }
                $stmt->close();
            } else {
                $error = "Format email tidak valid!";
            }
        } else {
            $error = "Nama mengandung karakter yang tidak diizinkan!";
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
            <div class="card-header bg-primary text-white">
                <h5 class="m-3 fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Pengguna</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form action="" method="POST">
                    <input type="hidden" name="id" value="<?php echo $data['id_pengguna']; ?>">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="pengguna.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>