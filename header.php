<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Toko Computer</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, Helvetica, sans-serif;
}

header{
    height:100px;
    padding:0 40px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:linear-gradient(120deg,#050008,#100018,#1b002d);
    border-bottom:3px solid #7200a8;
    box-shadow:0 5px 20px rgba(100,0,150,.5);
}

.logo{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo img{
    width:65px;
    height:65px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #9d00ff;
    box-shadow:0 0 15px rgba(157,0,255,.7);
}

.logo h1{
    color:#eee;
    font-family:"Wide Latin", Arial, sans-serif;
    font-size:27px;
    font-weight:900;
    letter-spacing:2px;
    text-shadow:0 0 8px rgba(150,0,255,.5);
}


/* Huruf D dibuat lebih besar */
.logo h1::first-letter{
    color:#9d00ff;
    font-size:40px;
}

nav{
    display:flex;
    gap:28px;
}

nav a{
    position:relative;
    padding:12px 5px;
    color:#ddd;
    text-decoration:none;
    font-weight:bold;
    font-size:17px;
    letter-spacing:1px;
    transition:.3s;
}

nav a::after{
    content:"";
    position:absolute;
    left:50%;
    bottom:3px;
    width:0;
    height:3px;
    background:#9d00ff;
    transform:translateX(-50%);
    transition:.3s;
}

nav a:hover{
    color:#c55cff;
    text-shadow:0 0 10px #9d00ff;
}

nav a:hover::after{
    width:70%;
}
</style>
</head>

<body>

<header>

    <div class="logo">
        <img src="gambar.jpg" alt="Logo">
        <h1>DComputer</h1>
    </div>

    <nav>
        <a href="index.php" target="Frame3">Home</a>
        <a href="login.php" target="Frame3">Login</a>
        <a href="produk.php" target="Frame3">Produk</a>
    </nav>

</header>

</body>
</html>