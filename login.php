<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#111,#24152f,#7200a8);
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:80vh;
    padding:20px;
}

.login-box{
    width:380px;
    background:#222;
    padding:25px;
    border-radius:12px;
    border:1px solid #444;
    box-shadow:0 8px 25px #0009;
}

.login-box h2{
    text-align:center;
    color:#fff;
    margin-bottom:20px;
    border-bottom:2px solid #7200a8;
    padding-bottom:10px;
}

table{
    width:100%;
}

td{
    padding:8px;
    color:#ddd;
}

input[type=text],
input[type=password],
select{
    width:100%;
    padding:9px;
    border:1px solid #555;
    border-radius:6px;
    background:#333;
    color:#fff;
}

input:focus,
select:focus{
    outline:none;
    border-color:#7200a8;
}

select option{
    background:#222;
    color:#fff;
}

input[type=submit],
input[type=reset]{
    padding:10px 20px;
    border:0;
    border-radius:6px;
    cursor:pointer;
    color:#fff;
    margin:5px;
    font-weight:bold;
}

input[type=submit]{
    background:#555;
}

input[type=submit]:hover{
    background:#7200a8;
}

input[type=reset]{
    background:#555;
}

input[type=reset]:hover{
    background:#7200a8;
}
</style>

</head>

<body>

<?php include "header.php"; ?>

<div class="container">

    <div class="login-box">

        <h2>Silahkan Login</h2>

        <form name="form_login" method="POST" action="login_exe.php">

            <table>

                <tr>
                    <td>Username</td>
                    <td>:</td>
                    <td>
                        <input
                            type="text"
                            name="username"
                            required
                        >
                    </td>
                </tr>

                <tr>
                    <td>Password</td>
                    <td>:</td>
                    <td>
                        <input
                            type="password"
                            name="password"
                            required
                        >
                    </td>
                </tr>

                <tr>
                    <td>Level</td>
                    <td>:</td>
                    <td>

                        <select name="level" required>

                            <option value="">
                                -- Pilih Level --
                            </option>

                            <option value="admin">
                                Admin
                            </option>

                            <option value="kasir">
                                Kasir
                            </option>

                        </select>

                    </td>
                </tr>

                <tr>
                    <td colspan="3" align="center">

                        <input
                            type="submit"
                            name="login"
                            value="Login"
                        >

                        <input
                            type="reset"
                            value="Batal"
                        >

                    </td>
                </tr>

            </table>

        </form>

    </div>

</div>

<?php include "footer.php"; ?>

</body>
</html>