<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sportatorium UMB — Venue & Event Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --accent: #3b82f6;
            --dark: #020617;
            --slate: #64748b;
            --light-bg: #f8fafc;
            --white: #ffffff;
            --card-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.1), 0 10px 20px -5px rgba(0, 0, 0, 0.04);
            --text-glow: 0 0 20px rgba(255, 255, 255, 0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* --- HERO SECTION --- */
        .hero {
            height: 100vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            /* Parallax Effect & Modern Gradient Overlay */
            background: linear-gradient(135deg, rgba(2, 6, 23, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%), 
                        url('assets/img/gedung_utama.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Parallax effect */
            color: white;
            text-align: center;
            padding: 0 20px;
            overflow: hidden;
        }

        /* Dekorasi background abstrak (Optional visual flair) */
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
            animation: rotate 30s linear infinite;
            z-index: 1;
            pointer-events: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .hero-content {
            max-width: 900px;
            z-index: 2;
            position: relative;
            animation: fadeUp 1s ease-out forwards;
        }

        .hero-content h1 {
            font-size: clamp(3rem, 5vw, 5.5rem); /* Responsive Font */
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 24px;
            line-height: 1.1;
            background: linear-gradient(to right, #fff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .hero-content p {
            font-size: clamp(1.1rem, 2vw, 1.35rem);
            margin-bottom: 48px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        /* --- BUTTONS --- */
        .btn-group { 
            display: flex; 
            gap: 20px; 
            justify-content: center; 
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1rem;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.5);
            border: 2px solid transparent;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
            box-shadow: 0 20px 35px -5px rgba(37, 99, 235, 0.6);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .btn-outline:hover {
            background: white;
            color: var(--dark);
            border-color: white;
            transform: translateY(-3px);
        }

        /* --- SECTION STYLING --- */
        .section {
            padding: 120px 8%;
            background: var(--light-bg);
            position: relative;
        }

        .section-header {
            max-width: 800px;
            margin-bottom: 70px;
            position: relative;
        }

        .section-header span {
            color: var(--primary);
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            display: block;
            margin-bottom: 12px;
        }

        .section-header h2 {
            font-size: clamp(2.2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--dark);
            line-height: 1.2;
        }

        /* --- CARD DESIGN --- */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 40px;
        }

        .event-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .event-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--card-shadow);
            border-color: rgba(37, 99, 235, 0.2);
        }

        .img-box {
            width: 100%;
            height: 260px;
            background: #e2e8f0;
            overflow: hidden;
            position: relative;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        /* Gradient overlay on image for text readability if needed */
        .img-box::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to top, rgba(0,0,0,0.3), transparent);
            opacity: 0.6;
        }

        .event-card:hover .img-box img { 
            transform: scale(1.08); 
        }

        .event-info { 
            padding: 32px; 
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .event-info h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--dark);
            line-height: 1.3;
        }

        .event-info p {
            color: var(--slate);
            font-size: 1rem;
            line-height: 1.7;
            font-weight: 400;
        }

        /* --- FOOTER --- */
        footer {
            padding: 80px 8%;
            background: var(--dark);
            color: white;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-grid {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .footer-grid h2 {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(to right, #fff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .admin-btn {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
            padding: 10px 20px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
        }

        .admin-btn:hover { 
            color: white; 
            border-color: white;
            background: rgba(255,255,255,0.05);
        }

        /* --- ANIMATIONS --- */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.5rem; }
            .section { padding: 80px 20px; }
            .event-grid { grid-template-columns: 1fr; }
            .footer-grid { flex-direction: column; text-align: center; }
            .footer-grid div { text-align: center !important; }
        }
    </style>
</head>
<body>

    <section class="hero">
        <div class="hero-content">
            <h1>Sportatorium UMB</h1>
            <p>Pusat kegiatan megah di jantung Kota Bengkulu. Menyatukan kemanusiaan, olahraga, dan prestasi dalam satu atap.</p>
            <div class="btn-group">
                <a href="form_pengajuan.php" class="btn btn-primary">Reservasi Gedung</a>
                <a href="cek_status.php" class="btn btn-outline">Lihat Jadwal</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <span>The Experience</span>
            <h2>Ruang Saksi Sejarah Berbagai Agenda Besar.</h2>
        </div>

        <div class="event-grid">
            <div class="event-card">
                <div class="img-box">
                    <img src="assets/img/gaza.jpg" alt="Konser Gaza">
                </div>
                <div class="event-info">
                    <h3>Vanue Konser Kemanusiaan All Eyes On Gaza</h3>
                    <p>Universitas Muhammadiyah Bengkulu dengan fasilitas Sportatorium kembali mendapatkan kepercayaan sebagai vanue konser kemanusiaan bertajuk All Eyes On Gaza yang dihelat Sabtu 27 Juli 2024. Kepercayaan publik ini bukanlah kesempatan pertama penyelenggaraan konser dengan menghadirkan ribuan massa. Tercatat kurang lebih 2.000 massa menghadiri konser kemanusiaan yang diselenggarakan gabungan beragam lembaga kemunisiaan dan amal provinsi Bengkulu. Turut memeriahkan konser amal ini group nasyid Salsabila Rafflesia Bengkulu, Shoutul Harokah dan penyanyi legendaris Inka Christie, tampak hadir pula gubernur Bengkulu Rohidin Mersyah.</p>
                </div>
            </div>

            <div class="event-card">
                <div class="img-box">
                    <img src="assets/img/taekwondo.jpg" alt="Kejurnas Taekwondo">
                </div>
                <div class="event-info">
                    <h3>Kejurnas Taekwondo Kemenpora RI</h3>
                    <p>Universitas Muhammdiyah Bengkulu dengan fasilitas olahraganya Sportatorium kembali mendapatkan kepercayaan sebagi vanue kejurnas taekwondo pelajar pada 5-7 Juli 2024. Kepercayaan publik ini bukanlah kesempatan pertama event nasional yang diselenggarakan di tempat ini. Dengan kapasitas 4.000an penonton dan fasilitas lengkap keberadaan sportatorium UMB semakin dipercaya masyarakat Bengkulu. Kemegahan gedung dan fasilitas olahraga ini menjadi daya tarik tersendiri bagi peserta yang berasal dari penjuru bumi rafflesia dan provinsi tetangga.</p>
                </div>
            </div>

            <div class="event-card">
                <div class="img-box">
                    <img src="assets/img/kapoldacup.jpg" alt="Kapolda cup">
                </div>
                <div class="event-info">
                    <h3>Kapolda Cup 2025</h3>
                    <p>Dalam rangka memeriahkan Hari Bhayangkara ke-78, Kepolisian Daerah (Polda) Bengkulu bersama Pengprov Persatuan Tenis Meja Seluruh Indonesia (PTMSI) Bengkulu menggelar Turnamen Tenis Meja Kapolda Cup 2025. Kegiatan ini resmi dibuka oleh Kapolda Bengkulu Irjen Pol. Mardiyono, S.I.K., M.Si di Sportatorium Universitas Muhammadiyah Bengkulu (UMB), Sabtu (12/7/2025)</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div>
                <h2 style="margin-bottom: 10px;">Sportatorium UMB</h2>
                <p style="opacity: 0.6; max-width: 400px; line-height: 1.6;">Jl. Adam Malik KM 9, Sidomulyo, Gading Cempaka, Kota Bengkulu. Universitas Muhammadiyah Bengkulu.</p>
            </div>
            <div style="text-align: right;">
                <a href="admin/login.php" class="admin-btn">Akses Sistem Admin &rarr;</a>
            </div>
        </div>
    </footer>

</body>
</html>