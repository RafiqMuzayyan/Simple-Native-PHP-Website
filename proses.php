<?php
include("config.php");
if (isset($_POST['tambah'])) {

    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];

    $sql = "INSERT INTO sembako
            (nama_barang, kategori, harga, stok, satuan)
            VALUES
            ('$nama_barang', '$kategori', '$harga', '$stok', '$satuan')";

    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php');
        exit;
    } else {
        die("Gagal menambahkan data!");
    }
}
if (isset($_POST['simpan'])) {

    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];
    $id = $_POST['id'];

    $sql = "UPDATE sembako SET
            nama_barang='$nama_barang',
            kategori='$kategori',
            harga='$harga',
            stok='$stok',
            satuan='$satuan'
            WHERE id='$id'";

    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php');
        exit;
    } else {
        die("Gagal mengubah data!");
    }
}
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM sembako WHERE id='$id'";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php');
        exit;
    } else {
        die("Gagal menghapus data!");
    }

} else {
    die("ID tidak ditemukan!");
}
// byrafiq
?>