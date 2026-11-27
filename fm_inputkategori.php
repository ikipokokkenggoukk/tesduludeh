<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Input Data Kategori</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,Helvetica,sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#111,#2b2b2b,#8b0000);
}

.form-box{
    width:400px;
    background:#222;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.7);
    border:1px solid #444;
}

.form-box h2{
    text-align:center;
    color:#fff;
    margin-bottom:8px;
}

.subtitle{
    text-align:center;
    color:#aaa;
    font-size:14px;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    color:#ddd;
    font-weight:bold;
    margin-bottom:7px;
}

.form-group input{
    width:100%;
    padding:11px;
    border:1px solid #555;
    border-radius:7px;
    background:#333;
    color:#fff;
    font-size:14px;
}

.form-group input:focus{
    outline:none;
    border-color:#8b0000;
    box-shadow:0 0 5px rgba(139,0,0,.6);
}

.form-group input:disabled{
    color:#aaa;
    cursor:not-allowed;
}

.buttons{
    display:flex;
    gap:10px;
    margin-top:25px;
}

.buttons input{
    flex:1;
    padding:11px;
    border:0;
    border-radius:7px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.simpan{
    background:#555;
}

.simpan:hover{
    background:#777;
}

.batal{
    background:#8b0000;
}

.batal:hover{
    background:#c00000;
}

.icon{
    text-align:center;
    font-size:40px;
    margin-bottom:10px;
}
</style>

</head>

<body>

<?php
include "koneksi.php";

$sql = mysqli_query(
    $koneksi,
    "SELECT MAX(id_kategori) FROM t_kategori"
);

$tampil = mysqli_fetch_row($sql);
$id_kategori = $tampil[0] + 1;
?>

<div class="form-box">

    <div class="icon">⚙</div>

    <h2>INPUT DATA KATEGORI</h2>
    <div class="subtitle">
        Tambahkan kategori baru ke dalam sistem
    </div>

    <form method="POST" action="add_kategori.php">

        <div class="form-group">
            <label>Kode Kategori</label>

            <input
                type="text"
                value="<?= $id_kategori; ?>"
                disabled
            >

            <input
                type="hidden"
                name="id_kategori"
                value="<?= $id_kategori; ?>"
            >
        </div>

        <div class="form-group">
            <label>Nama Kategori</label>

            <input
                type="text"
                name="nama_kategori"
                placeholder="Masukkan nama kategori"
                required
            >
        </div>

        <div class="buttons">
            <input
                type="submit"
                value="Simpan"
                class="simpan"
            >

            <input
                type="reset"
                value="Batal"
                class="batal"
            >
        </div>

    </form>

</div>

</body>
</html>