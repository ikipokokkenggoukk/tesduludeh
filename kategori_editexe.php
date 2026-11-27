<?php
session_start();
if(!isset($_SESSION['username'])){
    echo"<script>
    alert('Silahkan Login Dulu....!!');
    top.location.href='login.php';
    </script>";
    exit;}

include "koneksi.php";
if(isset($_POST['update'])){
 $id_kategori = mysqli_real_escape_string($koneksi,$_POST['id_kategori']);
 $nama_kategori = mysqli_real_escape_string($koneksi,$_POST['nama_kategori']);
 $update = mysqli_query($koneksi,"UPDATE t_kategori SET nama_kategori='$nama_kategori' WHERE id_kategori='$id_kategori'");

 if($update){
    echo"<script>
    alert('kategori sudah diubah');
    window.location='lap_kategori.php';
    </script>";
    }else{
         echo"<script>
    alert('gagal mengubah kategori');</script>";
    }
 }
?>