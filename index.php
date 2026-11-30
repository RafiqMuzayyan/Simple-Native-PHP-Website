<?php
    include("config.php");

    $sql = "SELECT * FROM sembako";
    $query = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Sembako</title>
</head>
<body>

    <header>
        <h1>Data Barang Sembako</h1>
        <p>Daftar barang sembako yang tersedia.</p>
    </header>

    <nav>
        <a href="tambah.php">+ Tambah Barang</a>
    </nav>

    <br>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;

            while ($barang = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $barang['nama_barang']; ?></td>
                <td><?php echo $barang['kategori']; ?></td>
                <td>Rp <?php echo number_format($barang['harga'], 0, ',', '.'); ?></td>
                <td><?php echo $barang['stok']; ?></td>
                <td><?php echo $barang['satuan']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $barang['id']; ?>">Edit</a> |
                    <a href="proses.php?id=<?php echo $barang['id']; ?>"
                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                       Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>
        </tbody>

    </table>

    <footer>
        <p>Total data: <?php echo mysqli_num_rows($query); ?> barang</p>
    </footer>

</body>
</html>
