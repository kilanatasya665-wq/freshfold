<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FreshFold</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #06b6d4;
    --secondary: #3b82f6;
    --dark: #0f172a;
}

/* BODY */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b, #020617);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD GLASS */
.card {
    width: 100%;
    max-width: 420px;
    padding: 50px 40px;
    border-radius: 25px;
    backdrop-filter: blur(20px);
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    text-align: center;
    color: #fff;
    box-shadow: 0 25px 50px rgba(0,0,0,0.5);
}

/* LOGO */
.logo {
    width: 90px;
    margin-bottom: 20px;
}

/* TITLE */
.title {
    font-size: 2.4rem;
    font-weight: 600;
}

.title span {
    background: linear-gradient(to right, #06b6d4, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* TAGLINE */
.tagline {
    font-size: 0.8rem;
    letter-spacing: 3px;
    color: #94a3b8;
    margin-bottom: 30px;
}

/* BUTTON */
.btn-main {
    display: block;
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    margin-bottom: 15px;
    font-weight: 500;
    cursor: pointer;
    background: linear-gradient(to right, #06b6d4, #3b82f6);
    color: white;
    transition: 0.3s;
}

.btn-main:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(59,130,246,0.4);
}

/* OUTLINE BUTTON */
.btn-outline {
    display: block;
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    background: transparent;
    color: white;
    transition: 0.3s;
}

.btn-outline:hover {
    background: rgba(255,255,255,0.1);
}

/* FOOTER */
.footer {
    margin-top: 25px;
    font-size: 0.7rem;
    color: #64748b;
}
</style>

</head>

<body>

<div class="card">

    <img src="{{ asset('vendor/adminlte/dist/img/logo.png') }}" class="logo">

    <div class="title">Fresh<span>Fold</span></div>
    <div class="tagline">BERSIH • WANGI • RAPI</div>

    <a href="{{ route('register') }}" class="btn-main">Daftar Sekarang</a>
    <a href="{{ route('login') }}" class="btn-outline">Masuk</a>

    <div class="footer">© 2026 FreshFold</div>

</div>

</body>
</html>