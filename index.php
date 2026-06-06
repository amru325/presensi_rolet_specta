<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<!-- WAJIB SUPAYA TAMPILAN HP NORMAL -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Presensi Rolet Specta</title>

<style>
/* ANIMATIONS */
.fade-down { animation: fadeDown 1s ease forwards; }
.fade-left { animation: fadeLeft 1s ease forwards; }
.fade-right { animation: fadeRight 1s ease forwards; }
.fade-up { animation: fadeUp 1s ease forwards; }

@keyframes fadeDown {
    from {opacity:0; transform:translateY(-30px);}
    to {opacity:1; transform:translateY(0);}
}

@keyframes fadeLeft {
    from {opacity:0; transform:translateX(-40px);}
    to {opacity:1; transform:translateX(0);}
}

@keyframes fadeRight {
    from {opacity:0; transform:translateX(40px);}
    to {opacity:1; transform:translateX(0);}
}

@keyframes fadeUp {
    from {opacity:0; transform:translateY(40px);}
    to {opacity:1; transform:translateY(0);}
}

/* RESET */
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body {
    background:#f5f6fa;
    color:#2d3436;
}

/* NAVBAR */
nav {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:white;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

nav img {
    height:45px;
}

nav ul {
    list-style:none;
    display:flex;
    gap:25px;
}

nav ul li a {
    text-decoration:none;
    color:#2d3436;
    font-weight:bold;
}

nav ul li a:hover {
    color:#e84118;
}

/* HERO */
.hero {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:80px 100px;
}

.hero-text {
    max-width:500px;
}

.hero-text h1 {
    font-size:40px;
    color:#e84118;
}

.hero-text p {
    margin-top:15px;
    font-size:18px;
    line-height:1.6;
}

.hero img {
    width:300px;
}

/* LOGIN SECTION */
.login-section {
    background:white;
    padding:60px;
    text-align:center;
}

.login-section h2 {
    margin-bottom:30px;
    color:#2f3640;
}

.login-buttons {
    display:flex;
    justify-content:center;
    gap:30px;
}

.login-buttons a {
    text-decoration:none;
    padding:15px 30px;
    background:#e84118;
    color:white;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.login-buttons a:hover {
    background:#c23616;
}

/* FOOTER */
footer {
    background:#2f3640;
    color:white;
    padding:30px;
    text-align:center;
    margin-top:50px;
}

footer p {
    margin:8px 0;
}

footer span {
    color:#e84118;
}

/* ================= RESPONSIVE ANDROID ================= */
@media(max-width:768px) {

    nav {
        padding:10px;
        flex-direction:column;
        gap:10px;
    }

    nav ul {
        gap:15px;
    }

    .hero {
        flex-direction:column;
        text-align:center;
        padding:30px 15px;
    }

    .hero-text h1 {
        font-size:24px;
    }

    .hero-text p {
        font-size:14px;
    }

    .hero img {
        width:180px;
        margin-top:20px;
    }

    .login-section {
        padding:30px 15px;
    }

    .login-buttons {
        flex-direction:column;
        gap:12px;
    }

    .login-buttons a {
        width:100%;
        text-align:center;
        padding:12px;
    }

    footer {
        font-size:13px;
        padding:20px 10px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="fade-down">
    <img src="assets/img/logo-rolet.png" alt="Rolet Specta">
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#login">Login</a></li>
        <li><a href="#kontak">Kontak</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-text fade-left">
        <h1>Presensi Rolet Specta</h1>
        <p>
            Sistem presensi karyawan berbasis web untuk Rolet Specta Cafe & Resto.  
            Memudahkan pencatatan kehadiran, izin, dan laporan secara cepat dan akurat.
        </p>
    </div>

    <img src="assets/img/logo-rolet.png" class="fade-right">
</section>

<!-- LOGIN -->
<section class="login-section fade-up" id="login">
    <h2>Login Presensi</h2>

    <div class="login-buttons">
    <a href="auth/login.php">Login Presensi</a>
    </div>
</section>

<!-- FOOTER -->
<footer id="kontak">
    <p>📞 Kontak Rolet Specta: <span>081234819907</span></p>
    <p>© 2026 Presensi Rolet Specta | Developed by Faesa</p>
</footer>

</body>
</html>
