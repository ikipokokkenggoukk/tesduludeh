<?php
session_start();

if(isset($_SESSION['username']) && isset($_SESSION['data1']))
{
    include "koneksi.php";
}
else
{
    header("Location:header_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Halaman Utama</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f4f4;
    color:#333;
}

/* Header */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:linear-gradient(135deg,#111,#2b2b2b,#8b0000);
    color:#fff;
    height:130px;
    padding:15px 20px;
    box-shadow:0 4px 10px rgba(0,0,0,.6);
    margin-bottom:20px;
}

.date{
    font-size:15px;
    font-weight:bold;
}

.user-info{
    font-size:14px;
    font-weight:bold;
}

.user-info a{
    color:#fff;
    text-decoration:none;
    background:#8b0000;
    padding:7px 14px;
    border-radius:5px;
    margin-left:10px;
    transition:.3s;
    border:1px solid #aaa;
}

.user-info a:hover{
    background:#c00000;
}

/* Footer */
footer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:linear-gradient(135deg,#111,#2b2b2b,#8b0000);
    color:white;
    padding:15px 0;
    overflow:hidden;
    white-space:nowrap;
    box-shadow:0 -4px 10px rgba(0,0,0,.6);
}

.running-text{
    display:inline-block;
    padding-left:100%;
    animation:jalan 30s linear infinite;
    font-size:18px;
    font-weight:bold;
    color:white;
    text-shadow:2px 2px 4px #000;
}

@keyframes jalan{
    from{
        transform:translateX(0);
    }
    to{
        transform:translateX(-200%);
    }
}
</style>

</head>
<body>

<div class="header">

    <div class="date">
        <?php echo date('d-m-Y'); ?>
    </div>

    <div class="user-info">
        <?php echo ucwords($_SESSION['username']); ?>
        |
        <a href="logout.php">Logout</a>
    </div>

</div>


</body>
</html>