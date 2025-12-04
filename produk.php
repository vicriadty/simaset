<?php
include 'koneksi.php';
include 'header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-info text-white">
        <h6 class="m-0 fw-bold"><i class="fas fa-boxes me-2"></i>Data Produk</h6>
        <a href="tambah_produk.php" class="btn btn-light btn-sm fw-bold text-info"><i class="fas fa-plus me-1"></i>Tambah Produk</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <!-- <th>No</th> -->
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM produk ORDER BY id_produk DESC";
                    $result = $koneksi->query($query);
                    $no = 1;

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>
                            <tr>
                                <!-- <td> ?php echo $no++; ?></td> -->
                                <td><?php echo htmlspecialchars($row['id_produk']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td class="text-center">
                                    <a href="edit_produk.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-warning btn-sm text-white"><i class="fas fa-edit"></i></a>
                                    <button onclick="konfirmasiHapus('hapus_produk.php?id=<?php echo $row['id_produk']; ?>')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Tidak ada data produk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<?php include 'footer.php'; ?>