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
    $query = "DELETE FROM t_produk WHERE id_barang = '$id'"; 
    $hapus = mysqli_query($koneksi, $query); 

    if ($hapus){ 
        echo "<script> 
        alert('Barang berhasil dihapus'); 
        window.location='lap_barang.php'; 
        </script>"; 
    } else { 
        echo "<script> 
        alert('Gagal menghapus barang'); 
        window.location='lap_barang.php'; 
        </script>"; 
    } 
} 
?>