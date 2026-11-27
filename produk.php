
<?php
include "header.php";
include "koneksi.php";

/* Mengambil data pencarian dan pilihan */
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$pilihan = isset($_GET['pilihan']) ? $_GET['pilihan'] : 'not_pilihan';


/* Jika tombol Cari ditekan tetapi kolom pencarian kosong */
if (isset($_GET['cari']) && $cari == '') {

    echo "<script>
        alert('Silahkan masukkan data produk yang ingin dicari!');
    </script>";
}


/* Jika ada data yang dicari */
if ($cari != '') {

    $safe = mysqli_real_escape_string($koneksi, $cari);


    /* Pencarian berdasarkan Kategori */
    if ($pilihan == 'kategori') {

        $query = mysqli_query($koneksi, "
            SELECT
                t_produk.id_barang,
                t_produk.nama_barang,
                t_kategori.nama_kategori,
                t_produk.spesifikasi,
                t_produk.harga,
                t_produk.stok,
                t_produk.gambar
            FROM t_produk
            JOIN t_kategori
            ON t_produk.id_kategori = t_kategori.id_kategori
            WHERE t_kategori.nama_kategori LIKE '%$safe%'
            ORDER BY t_produk.id_barang ASC
        ");


    /* Pencarian berdasarkan Produk */
    } elseif ($pilihan == 'produk') {

        $query = mysqli_query($koneksi, "
            SELECT
                t_produk.id_barang,
                t_produk.nama_barang,
                t_kategori.nama_kategori,
                t_produk.spesifikasi,
                t_produk.harga,
                t_produk.stok,
                t_produk.gambar
            FROM t_produk
            JOIN t_kategori
            ON t_produk.id_kategori = t_kategori.id_kategori
            WHERE t_produk.nama_barang LIKE '%$safe%'
            ORDER BY t_produk.id_barang ASC
        ");


    /* Belum memilih pilihan */
    } else {

        echo "<script>
            alert('Tentukan pilihan data produk terlebih dahulu!');
        </script>";

        $query = mysqli_query($koneksi, "
            SELECT
                t_produk.id_barang,
                t_produk.nama_barang,
                t_kategori.nama_kategori,
                t_produk.spesifikasi,
                t_produk.harga,
                t_produk.stok,
                t_produk.gambar
            FROM t_produk
            JOIN t_kategori
            ON t_produk.id_kategori = t_kategori.id_kategori
            ORDER BY t_produk.id_barang ASC
        ");
    }


/* Jika tidak melakukan pencarian */
} else {

    $query = mysqli_query($koneksi, "
        SELECT
            t_produk.id_barang,
            t_produk.nama_barang,
            t_kategori.nama_kategori,
            t_produk.spesifikasi,
            t_produk.harga,
            t_produk.stok,
            t_produk.gambar
        FROM t_produk
        JOIN t_kategori
        ON t_produk.id_kategori = t_kategori.id_kategori
        ORDER BY t_produk.id_barang ASC
    ");
}


/* Menghitung jumlah produk */
$total_produk = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Produk</title>


<style>

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,Helvetica,sans-serif;
    background:linear-gradient(135deg,#111,#24152f,#7200a8);
    color:#fff;
}


/* =========================
   CONTAINER PRODUK
========================= */

.produk-container{
    padding:30px 15px;
    min-height:650px;
}


/* =========================
   PENCARIAN
========================= */

.search-area{
    display:flex;
    gap:10px;
    align-items:center;
    margin-bottom:25px;
}

.form-search{
    display:flex;
    gap:8px;
}

.form-search input{
    width:250px;
    padding:11px;
    border:1px solid #555;
    border-radius:8px;
    background:#333;
    color:#fff;
}

.form-search input::placeholder{
    color:#aaa;
}

.form-search input:focus{
    outline:none;
    border-color:#7200a8;
    box-shadow:0 0 5px rgba(114,0,168,.5);
}


/* Pilihan kategori */

.form-search select{
    padding:10px 14px;
    border:1px solid #555;
    border-radius:8px;
    background:#333;
    color:#fff;
    font-size:14px;
    cursor:pointer;
}

.form-search select:focus{
    outline:none;
    border-color:#7200a8;
}

.form-search select option{
    background:#222;
    color:#fff;
}


/* Tombol cari */

.form-search button{
    padding:10px 18px;
    border:none;
    border-radius:8px;
    background:#555;
    color:#fff;
    cursor:pointer;
    font-weight:bold;
}

.form-search button:hover{
    background:#7200a8;
}


/* Jumlah produk */

.search-area > span{
    color:#ddd;
    font-weight:bold;
}


/* =========================
   GRID PRODUK
========================= */

.produk-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:15px;
}


/* =========================
   KARTU PRODUK
========================= */

.produk-card{
    background:#222;
    border:1px solid #444;
    border-radius:15px;
    overflow:hidden;
    transition:.3s;
    box-shadow:0 5px 15px rgba(0,0,0,.5);
}

.produk-card:hover{
    transform:scale(1.03);
    border-color:#7200a8;
    box-shadow:0 10px 25px rgba(114,0,168,.5);
}


/* =========================
   GAMBAR PRODUK
========================= */

.gambar-produk{
    height:250px;
    padding:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    background:#333;
}

.gambar-produk img{
    width:100%;
    height:100%;
    object-fit:contain;
    transition:.3s;
}

.produk-card:hover .gambar-produk img{
    transform:scale(1.08);
}


/* =========================
   INFORMASI PRODUK
========================= */

.produk-info{
    padding:14px;
    background:#222;
}

.produk-info h3{
    font-size:15px;
    color:#fff;
    margin:0 0 7px;
    font-weight:bold;
}

.produk-info p{
    font-size:12px;
    color:#aaa;
    margin:4px 0;
}


/* Rating */

.rating{
    color:#f5b400!important;
    font-size:12px!important;
}


/* Harga */

.produk-info h4{
    font-size:18px;
    margin:8px 0;
    color:#fff;
}


/* =========================
   TOMBOL DETAIL
========================= */

.btn-pilih{
    display:block;
    padding:10px;
    background:#555;
    color:#fff;
    text-align:center;
    text-decoration:none;
    border-radius:7px;
    font-weight:bold;
}

.btn-pilih:hover{
    background:#7200a8;
}


/* =========================
   TIDAK DITEMUKAN
========================= */

.tidak-ditemukan{
    grid-column:1/-1;
    padding:50px;
    background:#222;
    text-align:center;
    color:#aaa;
    border:1px solid #444;
    border-radius:10px;
}


/* =========================
   TABLET
========================= */

@media(max-width:1200px){

    .produk-grid{
        grid-template-columns:repeat(4,1fr);
    }

}


/* =========================
   TABLET KECIL
========================= */

@media(max-width:900px){

    .produk-grid{
        grid-template-columns:repeat(3,1fr);
    }

}


/* =========================
   HP
========================= */

@media(max-width:700px){

    .produk-grid{
        grid-template-columns:repeat(2,1fr);
    }

}


/* =========================
   HP KECIL
========================= */

@media(max-width:450px){

    .produk-grid{
        grid-template-columns:1fr;
    }

    .search-area{
        flex-wrap:wrap;
    }

    .form-search{
        width:100%;
    }

    .form-search input{
        width:100%;
    }

    .form-search select{
        width:auto;
    }

}

</style>

</head>


<body>

<div class="produk-container">


    <!-- =========================
         FORM PENCARIAN
    ========================== -->

    <div class="search-area">

        <form method="GET" class="form-search">

            <input
                type="text"
                name="cari"
                placeholder="Pencarian spesifik..."
                value="<?= htmlspecialchars($cari); ?>"
            >


            <select name="pilihan">

                <option
                    value="not_pilihan"
                    <?= $pilihan == 'not_pilihan' ? 'selected' : ''; ?>
                >
                    --- Silahkan Pilih ---
                </option>

                <option
                    value="kategori"
                    <?= $pilihan == 'kategori' ? 'selected' : ''; ?>
                >
                    Kategori
                </option>

                <option
                    value="produk"
                    <?= $pilihan == 'produk' ? 'selected' : ''; ?>
                >
                    Produk
                </option>

            </select>


            <button type="submit">
                Cari
            </button>

        </form>


        <span>
            <?= $total_produk; ?> produk
        </span>

    </div>


    <!-- =========================
         DAFTAR PRODUK
    ========================== -->

    <div class="produk-grid">

        <?php if ($total_produk > 0): ?>

            <?php while ($data = mysqli_fetch_assoc($query)): ?>

                <div class="produk-card">


                    <!-- GAMBAR PRODUK -->

                    <div class="gambar-produk">

                        <?php if (!empty($data['gambar'])): ?>

                            <img
                                src="gambar/<?= htmlspecialchars($data['gambar']); ?>"
                                alt="<?= htmlspecialchars($data['nama_barang']); ?>"
                            >

                        <?php else: ?>

                            <span>
                                Tidak ada gambar
                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- INFORMASI PRODUK -->

                    <div class="produk-info">

                        <h3>
                            <?= htmlspecialchars($data['nama_barang']); ?>
                        </h3>


                        <p>
                            Kategori:
                            <?= htmlspecialchars(
                                $data['nama_kategori'] ?? '-'
                            ); ?>
                        </p>


                        <p>
                            Stok:
                            <?= htmlspecialchars($data['stok']); ?>
                        </p>


                        <p class="rating">
                            ★ 0.0 • 0 Terjual
                        </p>


                        <h4>
                            Rp
                            <?= number_format(
                                $data['harga'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </h4>


                        <!-- DETAIL PRODUK -->

                        <a
                            href="penjualan.php?id_barang=<?= urlencode($data['id_barang']); ?>"
                            class="btn-pilih"
                        >
                            Lihat Detail
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>


        <?php else: ?>

            <div class="tidak-ditemukan">
                Produk tidak ditemukan.
            </div>

        <?php endif; ?>

    </div>

</div>


<?php include "footer.php"; ?>

</body>

</html>

