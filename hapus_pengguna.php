<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: pengguna.php?pesan=hapus");
    } else {
        header("Location: pengguna.php?pesan=gagal");
    }
    $stmt->close();
} else {
    header("Location: pengguna.php");
}
?>
