<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Diri</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #22c55e, #3b82f6);
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            background: #ffffff;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .header img {
            width: 180px;
            height: 180px;
            border-radius: 20px;
            object-fit: cover;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .header h1 {
            margin: 0;
            font-size: 34px;
            background: linear-gradient(90deg, #22c55e, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            margin-top: 10px;
            font-size: 16px;
            color: #555;
        }

        .section {
            margin-top: 45px;
            text-align: left;
        }

        .section h2 {
            font-size: 22px;
            margin-bottom: 14px;
            color: #2563eb;
            border-left: 6px solid #22c55e;
            padding-left: 12px;
        }

        .section p {
            font-size: 15px;
            line-height: 1.7;
            color: #444;
        }

        .back {
            margin-top: 40px;
            text-align: center;
        }

        .back a {
            padding: 10px 22px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .back a:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
       
        <img src="/orang4.jpg" alt="Foto Profil">

        <div>
            <h1>SUCI RAMADHANI</h1>
            <p>Mahasiswa | PBWL | Web Developer Pemula</p>
        </div>
    </div>

    <div class="section">
        <h2>Tentang Saya</h2>
        <p>
            Saya adalah mahasiswa yang sedang mengerjakan project Portofolio
            Kelompok PBWL menggunakan Laravel sebagai Menyusun laporan dan pengujian aplikasi.
        </p>
    </div>

    <div class="section">
        <h2>Kontak</h2>
        <p>Email : suci87015@gmail.com<</p>
        <p>Instagram : @suci3</p>
    </div>

    <div class="back">
        <a href="/">← Kembali ke Home</a>
    </div>

</div>

</body>
</html>
