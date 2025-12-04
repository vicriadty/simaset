 <?php
    include 'koneksi.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $email = $_POST['email'];

        // Validasi sederhana
        if (!empty($nama) && !empty($email)) {
            if (preg_match("/^[a-zA-Z0-9\s\-\.,]+$/", $nama)) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    // Prepared Statement
                    $stmt = $koneksi->prepare("INSERT INTO pengguna (nama, email) VALUES (?, ?)");
                    $stmt->bind_param("ss", $nama, $email);

                    try {
                        if ($stmt->execute()) {
                            header("Location: pengguna.php?pesan=sukses");
                            exit();
                        }
                    } catch (mysqli_sql_exception $e) {
                        if ($e->getCode() == 1062) {
                            $error = "Email sudah terdaftar! Silakan gunakan email lain.";
                        } else {
                            $error = "Gagal menyimpan data: " . $e->getMessage();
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
                 <h5 class="m-3 fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Pengguna</h5>
             </div>
             <div class="card-body">
                 <?php if (isset($error)) { ?>
                     <div class="alert alert-danger" role="alert">
                         <?php echo $error; ?>
                     </div>
                 <?php } ?>

                 <form action="" method="POST" onsubmit="konfirmasiSimpan(event)">
                     <div class="mb-3">
                         <label for="nama" class="form-label">Nama Lengkap</label>
                         <input type="text" class="form-control" id="nama" name="nama" required>
                     </div>
                     <div class="mb-3">
                         <label for="email" class="form-label">Email</label>
                         <input type="email" class="form-control" id="email" name="email" required>
                     </div>
                     <div class="d-flex justify-content-between">
                         <a href="pengguna.php" class="btn btn-secondary">Kembali</a>
                         <button type="submit" class="btn btn-success">Simpan</button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>

 <?php include 'footer.php'; ?>