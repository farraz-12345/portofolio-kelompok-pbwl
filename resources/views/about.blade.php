<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Diri Anggota - Portofolio PBWL</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #22c55e, #3b82f6, #a855f7, #ec4899);
            background-size: 300% 300%;
            animation: bgMove 12s ease infinite;
        }

        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        header {
            padding: 70px 20px;
            text-align: center;
            color: white;
        }

        header h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        header p {
            font-size: 18px;
            opacity: 0.95;
        }

        header a {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 26px;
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
            padding: 70px 30px;
            margin-top: -30px;
        }

        .wrapper {
            max-width: 1000px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
            text-align: left;
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            background: linear-gradient(90deg, #22c55e, #3b82f6, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card p {
            margin: 6px 0;
            color: #444;
            font-size: 14px;
        }

        .role {
            font-weight: bold;
            margin-bottom: 10px;
            color: #6b21a8;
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
    <h1>Data Diri</h1>
    <p>Profil singkat </p>
    <a href="/">Kembali ke Beranda</a>
</header>

<section>
    <div class="wrapper">

        <div class="card">
            <h3>Data 1</h3>
            <div class="role">MHD. FARRAZ FATIH</div>
            <p>NIM : 0702232118</p>
            <p>Kelas : Sistem Informasi-5</p>
            <p>Program Studi : Sistem Informasi</p>
            <p>Fakultas : Sains dan Teknologi</p>
            <p>Jenis Kelamin: Laki-laki</p>
            <p>Email : farrazfatih25@gmail.com</p>
        </div>

        <div class="card">
            <h3>Data 2</h3>
            <div class="role">SHERLY PITALOKA</div>
            <p>NIM : 0702232126</p>
            <p>Kelas : Sistem Informasi-5</p>
            <p>Program Studi : Sistem Informasi</p>
            <p>Fakultas : Sains dan Teknologi</p>
            <p>Jenis Kelamin: Perempuan</p>
            <p>Email : sherlypitaloka6@gmail.com</p>
        </div>

        <div class="card">
            <h3>Data 3</h3>
            <div class="role">MHD. AYYUB ARDI</div>
            <p>NIM : 0702233159</p>
            <p>Kelas : Sistem Informasi-5</p>
            <p>Program Studi : Sistem Informasi</p>
            <p>Fakultas : Sains dan Teknologi</p>
            <p>Jenis Kelamin: Laki-laki</p>
            <p>Email : mhdayubardi14@gmail.com</p>
        </div>

        <div class="card">
            <h3>Data 4</h3>
            <div class="role">SUCI RAMADHANI</div>
            <p>NIM : 0702231023</p>
            <p>Kelas : Sistem Informasi-5</p>
            <p>Program Studi : Sistem Informasi</p>
            <p>Fakultas : Sains dan Teknologi</p>
            <p>Jenis Kelamin: Perempuan</p>
            <p>Email : suci87015@gmail.com</p>
        </div>

    </div>
</section>

<footer>
    © 2025 Kelompok PBWL
</footer>

</body>
</html>
