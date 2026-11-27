```php
<?php
include "koneksi.php";

$id = $_GET['id'];

$sql_tampil = mysqli_query(
    $koneksi,
    "SELECT * FROM t_produk WHERE id_barang='$id'"
);

$tampil = mysqli_fetch_array($sql_tampil);

if (!$tampil) {
    echo "<script>
        alert('Data barang tidak ditemukan!');
        window.location.href='lap_barang.php';
    </script>";
    exit;
}

/* Ambil data kategori */
$sql_kategori = mysqli_query(
    $koneksi,
    "SELECT * FROM t_kategori ORDER BY id_kategori ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT BARANG</title>

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#111,#2b2b2b,#8b0000);
    color:#fff;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:80vh;
    padding:20px;
}

.login-box{
    width:500px;
    background:#222;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 20px rgba(0,0,0,.7);
    border:1px solid #444;
}

.login-box h2{
    text-align:center;
    margin-bottom:20px;
    color:#fff;
    border-bottom:2px solid #8b0000;
    padding-bottom:10px;
}

table{
    width:100%;
}

td{
    padding:8px;
}

input[type=text],
input[type=number],
input[type=file],
select,
textarea{
    width:100%;
    padding:8px;
    border:1px solid #555;
    border-radius:5px;
    box-sizing:border-box;
    background:#333;
    color:#fff;
}

input:focus,
select:focus,
textarea:focus{
    outline:none;
    border-color:#8b0000;
}

input[type=file]{
    cursor:pointer;
}

select option{
    background:#222;
    color:#fff;
}

textarea{
    height:100px;
    resize:vertical;
    font-family:Arial,sans-serif;
}

input[type=submit],
input[type=reset]{
    padding:10px 20px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    color:white;
    margin:5px;
    font-weight:bold;
}

input[type=submit]{
    background:#555;
}

input[type=submit]:hover{
    background:#777;
}

input[type=reset]{
    background:#8b0000;
}

input[type=reset]:hover{
    background:#c00000;
}

.gambar-lama{
    margin-top:8px;
}

.gambar-lama img{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:5px;
    border:1px solid #555;
}

.keterangan{
    font-size:12px;
    color:#aaa;
    margin-top:5px;
}
</style>

</head>

<body>

<div class="container">

    <div class="login-box">

        <h2>EDIT DATA BARANG</h2>

        <form action="barang_editexe.php" method="POST" enctype="multipart/form-data">

            <table>

                <!-- ID BARANG -->
                <tr>
                    <td>ID Barang</td>
                    <td>:</td>
                    <td>

                        <input
                            type="text"
                            value="<?= htmlspecialchars($tampil['id_barang']); ?>"
                            disabled
                        >

                        <input
                            type="hidden"
                            name="id_barang"
                            value="<?= htmlspecialchars($tampil['id_barang']); ?>"
                        >

                    </td>
                </tr>

                <!-- NAMA BARANG -->
                <tr>
                    <td>Nama Barang</td>
                    <td>:</td>
                    <td>

                        <input
                            type="text"
                            name="nama_barang"
                            value="<?= htmlspecialchars($tampil['nama_barang']); ?>"
                            required
                        >

                    </td>
                </tr>

                <!-- KATEGORI -->
                <tr>
                    <td>Kategori</td>
                    <td>:</td>
                    <td>

                        <select name="id_kategori" required>

                            <option value="">
                                ---------- Pilih Data Kategori ----------
                            </option>

                            <?php
                            while($kategori = mysqli_fetch_array($sql_kategori)){
                            ?>

                                <option
                                    value="<?= htmlspecialchars($kategori['id_kategori']); ?>"
                                    <?= ($kategori['id_kategori'] == $tampil['id_kategori']) ? 'selected' : ''; ?>
                                >
                                    <?= htmlspecialchars($kategori['id_kategori']); ?>
                                    ~
                                    <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                </option>

                            <?php
                            }
                            ?>

                        </select>

                    </td>
                </tr>

                <!-- SPESIFIKASI -->
                <tr>
                    <td>Spesifikasi</td>
                    <td>:</td>
                    <td>

                        <textarea
                            name="spesifikasi"
                            required
                        ><?= htmlspecialchars($tampil['spesifikasi']); ?></textarea>

                    </td>
                </tr>

                <!-- HARGA -->
                <tr>
                    <td>Harga</td>
                    <td>:</td>
                    <td>

                        <input
                            type="number"
                            name="harga"
                            value="<?= htmlspecialchars($tampil['harga']); ?>"
                            required
                        >

                    </td>
                </tr>

                <!-- STOK -->
                <tr>
                    <td>Stok</td>
                    <td>:</td>
                    <td>

                        <input
                            type="number"
                            name="stok"
                            value="<?= htmlspecialchars($tampil['stok']); ?>"
                            required
                        >

                    </td>
                </tr>

                <!-- GAMBAR -->
                <tr>
                    <td>Gambar</td>
                    <td>:</td>
                    <td>

                        <?php
                        if (!empty($tampil['gambar'])) {
                        ?>

                            <div class="gambar-lama">

                                <img
                                    src="gambar/<?= htmlspecialchars($tampil['gambar']); ?>"
                                    alt="Gambar Barang"
                                >

                            </div>

                            <div class="keterangan">
                                Gambar saat ini
                            </div>

                        <?php
                        }
                        ?>

                        <br>

                        <input
                            type="file"
                            name="gambar"
                            accept="image/*"
                        >

                        <div class="keterangan">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </div>

                        <input
                            type="hidden"
                            name="gambar_lama"
                            value="<?= htmlspecialchars($tampil['gambar']); ?>"
                        >

                    </td>
                </tr>

                <!-- TOMBOL -->
                <tr>
                    <td colspan="3" align="center">

                        <input
                            type="submit"
                            name="update"
                            value="UPDATE"
                        >

                        <input
                            type="reset"
                            value="BATAL"
                        >

                    </td>
                </tr>

            </table>

        </form>

    </div>

</div>

</body>
</html>
```
