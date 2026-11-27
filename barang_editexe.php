```php
<?php
session_start();

if(!isset($_SESSION['username'])){
    echo "<script>
    alert('Silahkan Login Dulu....!!');
    top.location.href='login.php';
    </script>";
    exit;
}

include "koneksi.php";

if(isset($_POST['update'])){

    $id_barang = mysqli_real_escape_string($koneksi,$_POST['id_barang']);
    $nama_barang = mysqli_real_escape_string( $koneksi,$_POST['nama_barang']);
    $id_kategori = mysqli_real_escape_string( $koneksi,$_POST['id_kategori']);
    $spesifikasi = mysqli_real_escape_string($koneksi,$_POST['spesifikasi']    );
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $gambar_lama = mysqli_real_escape_string($koneksi,$_POST['gambar_lama'] );


    /* Cek apakah ada gambar baru */
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){

        $nama_gambar = $_FILES['gambar']['name'];
        $tmp_gambar = $_FILES['gambar']['tmp_name'];

        $folder = "gambar/";

        /* Upload gambar baru */
        move_uploaded_file(
            $tmp_gambar,
            $folder . $nama_gambar
        );

        /* Hapus gambar lama jika ada */
        if(!empty($gambar_lama)){

            $file_lama = $folder . $gambar_lama;

            if(file_exists($file_lama)){
                unlink($file_lama);
            }
        }

        $gambar = mysqli_real_escape_string(
            $koneksi,
            $nama_gambar
        );

    }else{

        /* Jika tidak upload gambar baru */
        $gambar = $gambar_lama;
    }


    /* Update data barang */
    $update = mysqli_query(
        $koneksi,
        "UPDATE t_produk SET
            nama_barang='$nama_barang',
            id_kategori='$id_kategori',
            spesifikasi='$spesifikasi',
            harga='$harga',
            stok='$stok',
            gambar='$gambar'
        WHERE id_barang='$id_barang'"
    );


    if($update){

        echo "<script>
        alert('Barang sudah diubah');
        window.location='lap_barang.php';
        </script>";

    }else{

        echo "<script>
        alert('Gagal mengubah barang');
        window.location='lap_barang.php';
        </script>";

    }
}
?>
```
