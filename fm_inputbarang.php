<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Barang</title>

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

legend{
    text-align:center;
    font-size:20px;
    color:#fff;
}
</style>

</head>

<body>

<div class="container">

<div class="login-box">

<h2>FORM INPUT BARANG</h2>

<form action="add_barang.php" method="post" enctype="multipart/form-data">

<table>

<tr>
    <td>ID Barang</td>
    <td>:</td>
    <td>
        <input type="text" name="id_barang" required>
    </td>
</tr>

<tr>
    <td>Nama Barang</td>
    <td>:</td>
    <td>
        <input type="text" name="nama_barang" required>
    </td>
</tr>

<tr>
    <td>Kategori</td>
    <td>:</td>
    <td>

        <select name="id_kategori" required>

        <?php
        echo "<option value=''>---------- Pilih Data Kategori ----------</option>";

        $sqlkat=mysqli_query(
            $koneksi,
            "SELECT * FROM t_kategori ORDER BY id_kategori"
        );

        while($hasil=mysqli_fetch_array($sqlkat))
        {
            echo "<option value=\"" .
            htmlspecialchars($hasil['id_kategori']) .
            "\">" .
            htmlspecialchars($hasil['id_kategori']) .
            " ~ " .
            htmlspecialchars($hasil['nama_kategori']) .
            "</option>";
        }
        ?>

        </select>

    </td>
</tr>

<tr>
    <td>Spesifikasi</td>
    <td>:</td>
    <td>
        <textarea name="spesifikasi" rows="4"></textarea>
    </td>
</tr>

<tr>
    <td>Harga</td>
    <td>:</td>
    <td>
        <input type="text" name="harga">
    </td>
</tr>

<tr>
    <td>Stok</td>
    <td>:</td>
    <td>
        <input type="number" name="stok">
    </td>
</tr>

<tr>
    <td>Gambar</td>
    <td>:</td>
    <td>
        <input type="file" name="gambar">
    </td>
</tr>

<tr>
    <td colspan="3" align="center">

        <input type="submit" value="Simpan">
        <input type="reset" value="Hapus">

    </td>
</tr>

</table>

</form>

</div>

</div>

</body>
</html>