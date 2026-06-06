<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login | Presensi Rolet</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(120deg, #ffece6, #ffd6cc);
}

/* WRAPPER */
.login-wrapper{
    min-height:100vh;
    display:flex;
    align-items:flex-start;     /* BIAR NAIK KE ATAS */
    justify-content:center;
    padding-top:40px;           /* JARAK ATAS */
    padding-left:15px;
    padding-right:15px;
}

/* CARD */
.login-card{
    background:white;
    width:100%;
    max-width:400px;
    border-radius:18px;
    padding:24px 18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    text-align:center;
}

/* LOGO – ikut gaya punyamu */
.login-card img{
    width:90px;
    max-width:100%;
    margin-bottom:8px;
}

/* JUDUL */
.login-card h2{
    margin:5px 0 18px 0;
    color:#222;
}

/* FORM */
.form-group{
    text-align:left;
    margin-bottom:14px;
    width:100%;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    color:#555;
    font-size:14px;
}

.form-group input{
    width:100%;
    box-sizing:border-box;   /* INI BIAR GA NGELEBAR KELUAR */
    padding:11px;
    border-radius:10px;
    border:1px solid #ccc;
    font-size:15px;
    outline:none;
}

.form-group input:focus{
    border-color:#e84118;
    box-shadow:0 0 0 3px rgba(232,65,24,0.15);
}

/* BUTTON */
.btn-login{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#e84118;
    color:white;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
    margin-top:6px;
}

.btn-login:hover{
    background:#c23616;
}

/* BACK */
.back{
    display:inline-block;
    margin-top:14px;
    text-decoration:none;
    color:#e84118;
    font-size:14px;
}

/* RESPONSIVE HP */
@media(max-width:600px){

    .login-wrapper{
        padding-top:130px;   /* NAIKIN DI HP */
    }

    .login-card{
        padding:20px 14px;
    }

    .login-card img{
        width:80px;
    }

    .form-group input{
        font-size:14px;
    }
}
</style>

</head>

<body>

<div class="login-wrapper">

<div class="login-card">

<!-- LOGO -->
<img src="../assets/img/logo-rolet.png" alt="logo">

<h2>Login Presensi</h2>

<form action="proses_login.php" method="POST">

<div class="form-group">
<label>Username</label>
<input name="username" placeholder="Masukkan username" required>
</div>

<div class="form-group">
<label>Password</label>
<input name="password" type="password" placeholder="Masukkan password" required>
</div>

<button class="btn-login">Login</button>

</form>

<a href="../index.php" class="back">← Kembali ke Beranda</a>

</div>
</div>

</body>
</html>
