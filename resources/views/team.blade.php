<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tim Kami - Portofolio PBWL</title>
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
            padding: 60px 20px;
            color: white;
            text-align: center;
        }

        header h1 {
            font-size: 40px;
            margin-bottom: 8px;
        }

        header a {
            display: inline-block;
            margin-top: 20px;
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

        .team-wrapper {
            max-width: 1000px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
        }

        .team-info {
            text-align: left;
        }

        .team-info h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .team-info p {
            font-size: 16px;
            color: #444;
            line-height: 1.7;
        }

        .team-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        .card:nth-child(2) {
            margin-top: 30px;
        }

        .card:nth-child(4) {
            margin-top: 30px;
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            background: linear-gradient(90deg, #22c55e, #3b82f6, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .role {
            font-weight: bold;
            margin: 10px 0;
            color: #6b21a8;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: white;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            margin-top: 14px;
            padding: 8px 18px;
            background: #4f46e5; 
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
    }

        .btn:hover {
            background: #4338ca; 
    }

    

    </style>
</head>
<body>

<header>
    <h1>Tim Pengembang</h1>
    <p>Kolaborasi dalam membangun website portofolio PBWL</p>
    <a href="/">Kembali ke Beranda</a>
</header>

<section>
    <div class="team-wrapper">
        <div class="team-info">
            <h2>Siapa Kami?</h2>
            <p>
                Kami adalah kelompok mahasiswa yang bekerja sama dalam
                mengembangkan website portofolio menggunakan framework Laravel.
                Setiap anggota memiliki peran masing-masing agar project berjalan
                dengan baik dan terstruktur.
            </p>
        </div>

        <div class="team-cards">
            <div class="card">
                <h3>MHD. FARRAZ FATIH</h3>
                <div class="role">Frontend Developer</div>
                <p>Fokus pada tampilan dan pengalaman pengguna.</p>

                <a href="/orang1" class="btn">Lihat Profil</a>

            </div>

            <div class="card">
                <h3>SHERLY PITALOKA</h3>
                <div class="role">Backend Developer</div>
                <p>Mengatur logika program.</p>

                <a href="/orang2" class="btn">Lihat Profil</a>
            </div>

            <div class="card">
                <h3>MHD. AYYUB ARDI</h3>
                <div class="role">Database Engineer</div>
                <p>Mendesain struktur database.</p>

                <a href="/orang3" class="btn">Lihat Profil</a>
            </div>

            <div class="card">
                <h3>SUCI RAMADHANI</h3>
                <div class="role">Dokumentasi & Testing</div>
                <p>Menyusun laporan dan pengujian aplikasi.</p>

                <a href="/orang4" class="btn">Lihat Profil</a>
            </div>
        </div>
    </div>
</section>

<footer>
    © 2025 Kelompok PBWL
</footer>

</body>
</html>
