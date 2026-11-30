
<?php
include("config.php");

$id = $_GET['id'];

$sql = "SELECT * FROM sembako WHERE id='$id'";
$query = mysqli_query($db, $sql);
$barang = mysqli_fetch_assoc($query);

if (!$barang) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
</head>
<body>

    <header>
        <h1>Edit Data Barang</h1>
        <p>Ubah informasi barang sembako yang ingin diperbarui.</p>
    </header>

    <main>

        <form action="proses.php" method="POST">

            <fieldset>
                <legend>Form Edit Barang</legend>

                <table cellpadding="5">

                    <tr>
                        <td><label for="nama_barang">Nama Barang</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="nama_barang"
                                   name="nama_barang"
                                   value="<?php echo $barang['nama_barang']; ?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="kategori">Kategori</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="kategori"
                                   name="kategori"
                                   value="<?php echo $barang['kategori']; ?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="harga">Harga</label></td>
                        <td>:</td>
                        <td>
                            <input type="number" id="harga"
                                   name="harga" min="0"
                                   value="<?php echo $barang['harga']; ?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="stok">Stok</label></td>
                        <td>:</td>
                        <td>
                            <input type="number" id="stok"
                                   name="stok" min="0"
                                   value="<?php echo $barang['stok']; ?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="satuan">Satuan</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="satuan"
                                   name="satuan"
                                   value="<?php echo $barang['satuan']; ?>"
                                   required>
                        </td>
                    </tr>
                    <input type="hidden" name="id" id="id" value="<?php echo $barang['id']; ?>">
                    <tr>
                        <td colspan="3">
                            <input type="submit" name="simpan"
                                   value="Simpan Perubahan">
                            <a href="index.php">Kembali</a>
                        </td>
                    </tr>

                </table>

            </fieldset>

        </form>

    </main>

</body>
</html>
