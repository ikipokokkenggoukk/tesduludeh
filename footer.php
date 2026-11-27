<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Footer Berjalan</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

footer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:linear-gradient(135deg,#050008,#100018,#1b002d);
    color:white;
    padding:15px 0;
    overflow:hidden;
    white-space:nowrap;
    border-top:3px solid #7200a8;
    box-shadow:0 -4px 15px rgba(120,0,180,.5);
}

.running-text{
    display:inline-block;
    padding-left:100%;
    animation:jalan 30s linear infinite;
    font-size:18px;
    font-weight:bold;
    color:#e8d5ff;
    text-shadow:0 0 8px rgba(157,0,255,.6);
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

<footer>
    <div class="running-text">
        &copy; 2026 @dapollnihh | Selamat Datang di Sistem Informasi Toko Komputer | Terima Kasih Telah Berkunjung
    </div>
</footer>

</body>
</html>