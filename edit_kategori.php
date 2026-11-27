```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT KATEGORI</title>

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#111,#2b2b2b,#8b0000);
    color:#fff;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:80vh;
    padding:20px;
}

.login-box{
    width:500px;
    background:#222;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 20px rgba(0,0,0,.7);
    border:1px solid #444;
}

.login-box h2{
    text-align:center;
    margin-bottom:20px;
    color:#fff;
    border-bottom:2px solid #8b0000;
    padding-bottom:10px;
}

table{
    width:100%;
}

td{
    padding:8px;
}

input[type=text],
input[type=password],
select{
    width:100%;
    padding:8px;
    border:1px solid #555;
    border-radius:5px;
    box-sizing:border-box;
    background:#333;
    color:#fff;
}

input:focus,
select:focus{
    outline:none;
    border-color:#8b0000;
}

input[type=submit],
input[type=reset]{
    padding:10px 20px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    color:white;
    margin:5px;
    font-weight:bold;
}

input[type=submit]{
    background:#555;
}

input[type=submit]:hover{
    background:#777;
}

input[type=reset]{
    background:#8b0000;
}

input[type=reset]:hover{
    background:#c00000;
}
</style>

</head>

<body>

<?php
include "koneksi.php";

$id = $_GET['id'];

$sql_tampil = mysqli_query(
    $koneksi,
    "SELECT * FROM t_kategori WHERE id_kategori='$id'"
);

$tampil = mysqli_fetch_array($sql_tampil);
?>

<div class="container">

    <div class="login-box">

        <h2>EDIT DATA KATEGORI</h2>

        <form action="kategori_editexe.php" method="POST">

            <table>

                <tr>
                    <td>ID Kategori</td>
                    <td>:</td>
                    <td>

                        <input
                            type="text"
                            name="id_kategori"
                            value="<?= $tampil['id_kategori']; ?>"
                            disabled
                        >

                        <input
                            type="hidden"
                            name="id_kategori"
                            value="<?= $tampil['id_kategori']; ?>"
                        >

                    </td>
                </tr>

                <tr>
                    <td>Nama Kategori</td>
                    <td>:</td>
                    <td>

                        <input
                            type="text"
                            name="nama_kategori"
                            value="<?= $tampil['nama_kategori']; ?>"
                            required
                        >

                    </td>
                </tr>

                <tr>
                    <td colspan="3" align="center">

                        <input
                            type="submit"
                            name="update"
                            value="UPDATE"
                        >

                        <input
                            type="reset"
                            value="BATAL"
                        >

                    </td>
                </tr>

            </table>

        </form>

    </div>

</div>

</body>
</html>
```
