<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = mysqli_connect("localhost", "root", "", "db_sportatorium");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- AMBIL DATA SETTING ADMIN ---
$res_set = mysqli_query($conn, "SELECT wa_admin FROM settings WHERE id=1");
$data_set = mysqli_fetch_assoc($res_set);
$wa_admin = $data_set['wa_admin'] ?? '628xxx'; // Default jika data belum ada
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status - Sportatorium UMB</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-soft: #eef2ff;
            --dark: #0f172a;
            --slate: #64748b;
            --bg: #f1f5f9;
            --white: #ffffff;
            --whatsapp: #128c7e;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            background-image: radial-gradient(circle at 2px 2px, #e2e8f0 1px, transparent 0);
            background-size: 32px 32px;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 50px 40px;
            border-radius: 32px;
            max-width: 550px;
            width: 100%;
            box-shadow: var(--shadow-lg);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.7);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .icon-header {
            width: 70px;
            height: 70px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            margin: 0 auto 24px;
            font-size: 28px;
            box-shadow: var(--shadow-sm);
        }

        h2 {
            font-weight: 800;
            font-size: 28px;
            margin-bottom: 12px;
            letter-spacing: -1px;
            color: var(--dark);
        }

        .info {
            font-size: 15px;
            color: var(--slate);
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .search-box {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            position: relative;
        }

        input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            outline: none;
            transition: all 0.3s;
            text-align: center;
            background: var(--white);
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-soft);
        }

        button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 18px;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }

        .result-container {
            margin-top: 25px;
            text-align: left;
        }

        .limit-info {
            font-size: 13px;
            font-weight: 600;
            color: var(--slate);
            margin-bottom: 15px;
            text-align: center;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* --- MODERN STATUS CARDS --- */
        .status-card {
            background: var(--white);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .status-card:hover {
            transform: scale(1.02);
            box-shadow: var(--shadow);
            border-color: var(--primary-light);
        }

        .status-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 6px;
        }

        .status-info h4 {
            margin: 0 0 6px 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
        }

        .status-info p {
            margin: 0;
            font-size: 14px;
            color: var(--slate);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .badge {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Status Colors Logic */
        .status-disetujui::before { background: var(--success); }
        .badge-disetujui { background: #d1fae5; color: #065f46; }

        .status-ditolak::before { background: var(--danger); }
        .badge-ditolak { background: #fee2e2; color: #991b1b; }

        .status-pending::before { background: var(--warning); }
        .badge-pending { background: #fef3c7; color: #92400e; }

        .error-msg {
            background: #fff1f2;
            color: #be123c;
            padding: 20px;
            border-radius: 18px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid #ffe4e6;
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: center;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            color: var(--slate);
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
            padding: 10px 20px;
            border-radius: 12px;
        }

        .btn-back:hover {
            background: #f1f5f9;
            color: var(--primary);
        }

        /* Admin Contact Box */
        .admin-contact {
            margin-top: 30px;
            padding: 24px;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 1px solid #bbf7d0;
            border-radius: 24px;
            text-align: center;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .btn-wa-admin {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #075e54;
            color: white;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 15px;
            margin-top: 15px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(7, 94, 84, 0.2);
            width: 100%;
        }

        .btn-wa-admin:hover {
            background: #128c7e;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(7, 94, 84, 0.3);
        }

        @media (max-width: 480px) {
            .card { padding: 40px 20px; }
            h2 { font-size: 24px; }
            .status-card { flex-direction: column; align-items: flex-start; gap: 15px; }
            .badge { align-self: flex-start; }
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="icon-header">
            <i class="fa-solid fa-magnifying-glass-chart"></i>
        </div>
        
        <h2>Cek Status Reservasi</h2>
        <p class="info">Pantau perkembangan pengajuan gedung Anda secara transparan dan cepat.</p>
        
        <form method="GET" class="search-box">
            <div class="input-group">
                <input type="text" name="nomor" placeholder="Masukkan Nomor WhatsApp Anda" 
                       value="<?= isset($_GET['nomor']) ? htmlspecialchars($_GET['nomor']) : '' ?>" required>
            </div>
            <button type="submit">Cari Data Pengajuan</button>
        </form>

        <div class="result-container">
            <?php
            if(isset($_GET['nomor']) && !empty($_GET['nomor'])){
                $no_wa = mysqli_real_escape_string($conn, $_GET['nomor']);
                
                $query = mysqli_query($conn, "SELECT * FROM pengajuan WHERE no_wa = '$no_wa' ORDER BY id DESC LIMIT 2");
                
                if(mysqli_num_rows($query) > 0){
                    echo "<span class='limit-info'>2 Aktivitas Terakhir</span>";
                    
                    while($row = mysqli_fetch_array($query)){
                        $st = strtolower($row['status']);
                        $class = ($st == 'disetujui') ? 'disetujui' : (($st == 'ditolak') ? 'ditolak' : 'pending');
                        $icon = ($st == 'disetujui') ? 'fa-circle-check' : (($st == 'ditolak') ? 'fa-circle-xmark' : 'fa-clock-rotate-left');
                        ?>
                        
                        <div class="status-card status-<?= $class ?>">
                            <div class="status-info">
                                <h4><?= htmlspecialchars($row['nama_peminjam']) ?></h4>
                                <p><i class="fa-solid fa-calendar-day"></i> <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></p>
                                <p style="font-size: 12px; margin-top: 6px; color: var(--slate); opacity: 0.8;">
                                    <i class="fa-solid fa-building-user"></i> <?= htmlspecialchars($row['organisasi']) ?>
                                </p>
                            </div>
                            <span class="badge badge-<?= $class ?>">
                                <i class="fa-solid <?= $icon ?>" style="margin-right: 5px;"></i> <?= $row['status'] ?>
                            </span>
                        </div>

                        <?php
                    }
                    ?>
                    
                    <div class="admin-contact">
                        <p style="color: #15803d; font-weight: 700; font-size: 14px;">
                            <i class="fa-solid fa-headset" style="margin-right: 5px;"></i> Butuh konfirmasi lebih lanjut?
                        </p>
                        <a href="https://wa.me/<?= $wa_admin ?>" target="_blank" class="btn-wa-admin">
                            <i class="fa-brands fa-whatsapp" style="font-size: 20px;"></i> Chat Admin Sportatorium
                        </a>
                        <p style="font-size: 11px; color: #16a34a; margin-top: 12px; font-weight: 500;">Fast response pada jam kerja operasional</p>
                    </div>
                    
                    <?php

                } else {
                    echo "<div class='error-msg'>
                            <i class=\"fa-solid fa-circle-exclamation\" style=\"font-size: 18px;\"></i>
                            <span><b>Data tidak ditemukan.</b> Pastikan nomor WA Anda sudah benar.</span>
                          </div>";
                }
            }
            ?>
        </div>

        <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
    </div>

</body>
</html>