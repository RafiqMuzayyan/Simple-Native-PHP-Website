<?php
include("config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
</head>
<body>

    <header>
        <h1>Tambah Barang Sembako</h1>
        <p>Masukkan informasi barang yang ingin ditambahkan.</p>
    </header>

    <main>

        <form action="proses.php" method="POST">

            <fieldset>
                <legend>Form Tambah Barang</legend>

                <table cellpadding="5">

                    <tr>
                        <td><label for="nama_barang">Nama Barang</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="nama_barang"
                                   name="nama_barang" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="kategori">Kategori</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="kategori"
                                   name="kategori" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="harga">Harga</label></td>
                        <td>:</td>
                        <td>
                            <input type="number" id="harga"
                                   name="harga" min="0" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="stok">Stok</label></td>
                        <td>:</td>
                        <td>
                            <input type="number" id="stok"
                                   name="stok" min="0" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="satuan">Satuan</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="satuan"
                                   name="satuan" placeholder="Contoh: Kg, Liter"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="3">
                            <input type="submit" name="tambah" value="Tambah">
                            <a href="index.php">Kembali</a>
                        </td>
                    </tr>

                </table>

            </fieldset>

        </form>

    </main>

</body>
</html>
