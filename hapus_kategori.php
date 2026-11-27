<?php
session_start();
if (!isset($_SESSION['username'])){
    echo "<script>
    alert('Silahkan login dulu..!!');
    top.location.href='login.php';
    </script>";
    exit;
}
include 'koneksi.php'; // menggabungkan ke database
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Query menghapus data berdasarkan id
    $query = "DELETE FROM t_kategori WHERE id_kategori = '$id'";
    $hapus = mysqli_query($koneksi, $query);
    if ($hapus){
    echo "<script>
    alert('Kategori berhasil dihapus');
    window.location='lap_kategori.php';
    </script>";
}else {
    echo "<script>
    alert('Gagal menghapus kategori');</script>";
}
}
?>