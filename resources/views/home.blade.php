<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Portofolio Kelompok PBWL</title>
    <style>
        .logo-wrapper {
    margin-bottom: 20px;
    }

    .logo {
    width: 130px;
    height: 130px;
    object-fit: cover;
    border-radius: 50%;
    border: 6px solid rgba(255,255,255,0.9);
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    background: white;
    }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #22c55e, #3b82f6, #a855f7, #ec4899);
            background-size: 300% 300%;
            animation: bgMove 12s ease infinite;
            color: #111;
        }

        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        header {
            padding: 90px 20px;
            text-align: center;
            color: white;
        }

        header h1 {
            font-size: 44px;
            margin-bottom: 10px;
        }

        header p {
            font-size: 18px;
            opacity: 0.95;
        }

        nav {
            margin-top: 35px;
        }

        nav a {
            display: inline-block;
            margin: 8px;
            padding: 12px 26px;
            background: white;
            color: #7c3aed;
            text-decoration: none;
            border-radius: 999px;
            font-weight: bold;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        section {
            background: #f9fafb;
            border-radius: 40px 40px 0 0;
            padding: 70px 20px;
            margin-top: -40px;
            text-align: center;
        }

        .card {
            display: inline-block;
            background: white;
            width: 270px;
            margin: 15px;
            padding: 28px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            background: linear-gradient(90deg, #22c55e, #3b82f6, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: white;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>Portofolio Kelompok PBWL</h1>
    <p>selamat datang di project portofolio kelompok B</p>

    <nav>
        <a href="/about">Data Diri</a>
        <a href="/team">Nama Anggota Kelompok</a>
        <a href="/project">Project</a>
    </nav>
</header>

<section>
    <h2>Apa yang Kami Kerjakan?</h2>

    <div class="card">
        <h3>Membuat Laravel Website</h3>
        <p>Membangun website portofolio kelompok menggunakan Laravel.</p>
    </div>

    <div class="card">
        <h3>Kolaborasi Tim</h3>
        <p>Bekerja bersama untuk menyelesaikan tugas PBWL.</p>
    </div>

    <div class="card">
        <h3>Menyelesaikan tugas kelompok</h3>
        <p>Membuat suatu website menggunakan laravel</p>
    </div>
</section>

<footer>
    © 2025 Kelompok PBWL
</footer>

</body>
</html>
