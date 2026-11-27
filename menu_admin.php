<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:linear-gradient(135deg,#111,#2b2b2b,#8b0000);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:260px;
    background:rgba(0,0,0,0.55);
    backdrop-filter:blur(10px);
    padding:20px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.6);
    text-align:center;
}

img{
    width:150px;
    height:150px;
    border-radius:50%;
    border:4px solid #8b0000;
    margin-bottom:15px;
}

h3{
    color:white;
    margin:15px 0 10px;
    border-bottom:2px solid #8b0000;
    padding-bottom:5px;
}

a{
    display:block;
    text-decoration:none;
    background:#222;
    color:white;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
    border:1px solid #444;
}

a:hover{
    background:#8b0000;
    color:white;
    transform:translateX(5px);
}
</style>

</head>
<body>

<div class="container">

    <img src="gambar.jpg" alt="Logo">

    <h3>Menu Tambah Data</h3>

    <a href="fm_inputkategori.php" target="isi">Kategori</a>
    <a href="fm_inputbarang.php" target="isi">Barang</a>
    <a href="fm_inputpelanggan.php" target="isi">Pelanggan</a>

    <h3>Laporan</h3>

    <a href="lap_kategori.php" target="isi">Kategori</a>
    <a href="lap_barang.php" target="isi">Barang</a>
    <a href="lap_pelanggan.php" target="isi">Pelanggan</a>

</div>

</body>
</html>