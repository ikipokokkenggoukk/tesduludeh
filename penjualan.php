<?php
include "header.php";
include "koneksi.php";

if (!isset($_GET['id_barang'])) {
    echo "<script>
    alert('Produk tidak ditemukan');
    window.location='produk.php';
    </script>";
    exit;
}

$id_barang = mysqli_real_escape_string($koneksi, $_GET['id_barang']);

$query = mysqli_query($koneksi, "
    SELECT * FROM t_produk
    WHERE id_barang = '$id_barang'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
    alert('Produk tidak ditemukan');
    window.location='produk.php';
    </script>";
    exit;
}

$harga = $data['harga'];
$stok = $data['stok'];
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Beli Produk</title>

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#111,#24152f,#7200a8);
}

.penjualan{
    max-width:900px;
    margin:40px auto;
    padding:25px;
    background:#222;
    border:1px solid #444;
    border-radius:12px;
    box-shadow:0 8px 25px #0009;
    color:#fff;
}

.produk{
    display:flex;
    gap:30px;
}

.gambar{
    width:350px;
    height:350px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#333;
    border-radius:10px;
}

.gambar img{
    width:100%;
    height:100%;
    object-fit:contain;
}

.info{
    flex:1;
}

.info h2{
    color:#fff;
    margin-top:0;
}

.harga{
    font-size:22px;
    font-weight:bold;
    color:#c000ff;
}

.stok{
    color:#aaa;
}

.spesifikasi{
    margin:20px 0;
    padding-top:15px;
    border-top:1px solid #444;
}

.spesifikasi h3{
    color:#fff;
}

.spesifikasi p{
    white-space:pre-line;
    line-height:1.6;
    color:#ccc;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0 15px;
    border:1px solid #555;
    border-radius:7px;
    background:#333;
    color:#fff;
}

input:focus{
    outline:none;
    border-color:#7200a8;
}

.total{
    font-size:20px;
    font-weight:bold;
    margin:15px 0;
    color:#fff;
}

#total{
    color:#c000ff;
}

button{
    width:100%;
    padding:12px;
    border:0;
    border-radius:7px;
    background:#555;
    color:white;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
}

button:hover{
    background:#7200a8;
}

.kembali{
    display:block;
    margin-top:15px;
    padding:10px;
    text-align:center;
    background:#555;
    color:white;
    text-decoration:none;
    border-radius:7px;
}

.kembali:hover{
    background:#7200a8;
}

@media(max-width:700px){

    .produk{
        flex-direction:column;
    }

    .gambar{
        width:100%;
        height:250px;
    }

}
</style>

</head>

<body>

<div class="penjualan">

    <div class="produk">

        <div class="gambar">

            <?php if (!empty($data['gambar'])): ?>

                <img
                    src="gambar/<?= htmlspecialchars($data['gambar']); ?>"
                    alt="<?= htmlspecialchars($data['nama_barang']); ?>"
                >

            <?php else: ?>

                <span>Tidak ada gambar</span>

            <?php endif; ?>

        </div>


        <div class="info">

            <h2>
                <?= htmlspecialchars($data['nama_barang']); ?>
            </h2>

            <p class="harga">
                Rp <?= number_format($harga,0,',','.'); ?>
            </p>

            <p class="stok">
                Stok tersedia: <?= htmlspecialchars($stok); ?>
            </p>


            <div class="spesifikasi">

                <h3>Spesifikasi Produk</h3>

                <p>
                    <?= htmlspecialchars($data['spesifikasi']); ?>
                </p>

            </div>


            <form method="POST" action="proses_penjualan.php">

                <input
                    type="hidden"
                    name="id_barang"
                    value="<?= htmlspecialchars($data['id_barang']); ?>"
                >

                <input
                    type="hidden"
                    name="harga"
                    value="<?= htmlspecialchars($harga); ?>"
                >

                <label>Jumlah Beli</label>

                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="1"
                    max="<?= htmlspecialchars($stok); ?>"
                    value="1"
                    oninput="hitungTotal()"
                    required
                >

                <div class="total">
                    Total:
                    Rp <span id="total">
                        <?= number_format($harga,0,',','.'); ?>
                    </span>
                </div>

                <button type="submit">
                    Beli Produk
                </button>

            </form>

        </div>

    </div>


    <a href="produk.php" class="kembali">
        Kembali ke Produk
    </a>

</div>


<script>
function hitungTotal(){

    let jumlah = document.getElementById("jumlah").value;
    let harga = <?= $harga ?>;

    let total = jumlah * harga;

    document.getElementById("total").innerText =
        total.toLocaleString('id-ID');
}
</script>


<?php include "footer.php"; ?>

</body>
</html>