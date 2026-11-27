<?php
session_start();
if (!isset($_SESSION['username'])){ 
    echo "<script>
        alert('Silahkan login dulu..!!');
        window.top.location.href='login.php';
    </script>";
    exit;

}

include "koneksi.php";

if(isset($_POST['id_kategori'])&& isset($_POST['nama_kategori']))
    {
        $id_kategori = mysqli_real_escape_string($koneksi,
                       $_POST['id_kategori']);
        $nama_kategori=mysqli_real_escape_string($koneksi,
                       $_POST['nama_kategori']);

$sql = "INSERT INTO t_kategori (id_kategori, nama_kategori) 
      VALUES ('$id_kategori', '$nama_kategori')";

$simpan=mysqli_query($koneksi, $sql);
if ($simpan) {
echo "<script>
alert('Data kategori berhasil disimpan.'); window.location='fm_inputkategori.php';
</script>";
} else {}} echo "Gagal menyimpan data: " . mysqli_error($koneksi);

?>