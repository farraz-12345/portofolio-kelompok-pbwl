<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Project Portofolio - PBWL</title>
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
            text-decoration: none;
        }

        section {
            background: #f9fafb;
            border-radius: 40px 40px 0 0;
            padding: 70px 30px;
            margin-top: -30px;
        }

        .project {
            max-width: 900px;
            margin: 0 auto 40px;
            background: white;
            padding: 35px;
            border-radius: 28px;
            box-shadow: 0 14px 35px rgba(0,0,0,0.12);
            text-align: left;
        }

        .project h2 {
            margin-top: 0;
            font-size: 28px;
            background: linear-gradient(90deg, #22c55e, #3b82f6, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .project p {
            color: #444;
            line-height: 1.7;
        }

        .info {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .badge {
            padding: 8px 16px;
            border-radius: 999px;
            background: #ede9fe;
            color: #6b21a8;
            font-weight: bold;
            font-size: 14px;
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
    <h1>Project Portofolio</h1>
    <p>Kumpulan project yang dikerjakan oleh Kelompok PBWL</p>
    <a href="/">Kembali ke Beranda</a>
</header>

<section>

    <div class="project">
        <h2>Website Portofolio Kelompok PBWL</h2>
        <p>
            Project ini merupakan website portofolio kelompok yang dibuat
            menggunakan framework Laravel sebagai tugas mata kuliah
            Pemrograman Berbasis Web Lanjut (PBWL).
        </p>

        <div class="info">
            <span class="badge">Laravel</span>
            <span class="badge">PHP</span>
            <span class="badge">HTML & CSS</span>
            <span class="badge">Selesai</span>
        </div>
    </div>

    <div class="project">
        <h2>CRUD Data Skills</h2>
        <p>
            Fitur CRUD untuk mengelola data skills anggota kelompok,
            mencakup tambah, lihat, dan simpan data menggunakan Laravel.
        </p>

        <div class="info">
            <span class="badge">Laravel</span>
            <span class="badge">CRUD</span>
            <span class="badge">Controller</span>
            <span class="badge">Model</span>
            <span class="badge">Dalam Pengembangan</span>
        </div>
    </div>

</section>

<footer>
    © 2025 Kelompok PBWL
</footer>

</body>
</html>
