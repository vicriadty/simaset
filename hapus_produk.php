<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: produk.php?pesan=hapus");
    } else {
        header("Location: produk.php?pesan=gagal");
    }
    $stmt->close();
} else {
    header("Location: produk.php");
}
?>
