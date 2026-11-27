<?php
session_start();

//pemanggilan file koneksi.php
include "koneksi.php";

//instalasi variabel
$username=$_POST['username'];
$pasword=$_POST['password'];
$level=$_POST['level'];

//jika pilih buton login akan masuk ke perintah
// selanjutnya
if($_POST['login']);
{
    $sql_login=mysqli_query($koneksi,"SELECT * FROM t_username WHERE (username='$username' AND pasword='$pasword' AND level='$level')");
    $ada_baris=mysqli_num_rows($sql_login);
    $data1=mysqli_fetch_array($sql_login);

if(!$sql_login)
{
    echo mysqli_error($koneksi);
    return 0;
}

if($ada_baris>=1)
{
    echo "<center>";
    $_SESSION['username']=$username;
    $_SESSION['pasword']=$pasword;
    $_SESSION['level']=$level;
    $_SESSION['data1']=$data1;


if ($level=="admin"){
?>
<script language="JavaScript">
    alert("Login sudah berhasil");
    setTimeout('self.location.href="index_admin.php"', 10);
</script>
<?php
}
else if ($level=="kasir"){
?>
<script language="JavaScript">
    alert("Login sudah berhasil");
    setTimeout('self.location.href="index_kasir.php"', 10);
</script>
<?php
}}
else {
?>
<script language='JavaScript'>
    alert ('User/password/level anda salah, silahkan login lagi');
    setTimeout('self.location.href="login.php"', 10);
</script>
<?php
}}
?>