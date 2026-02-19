<?php
session_start();
if (!isset($_SESSION['admin_status']) || $_SESSION['admin_status'] != "login") { 
    header("location:login.php"); 
    exit(); 
}
$conn = mysqli_connect("localhost", "root", "", "db_sportatorium");

// 1. Logika Halaman & Filter (UPDATE: Tambah Filter Bulan & Tahun)
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';

// Ambil filter bulan dan tahun dari URL (jika ada), jika tidak pakai bulan & tahun sekarang
$f_bulan = isset($_GET['bulan']) ? mysqli_real_escape_string($conn, $_GET['bulan']) : date('m');
$f_tahun = isset($_GET['tahun']) ? mysqli_real_escape_string($conn, $_GET['tahun']) : date('Y');

// 2. Ambil Setting Global (WA Admin & QRIS)
$set_global = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));
$wa_admin_umb = $set_global['wa_admin'] ?? '628xxx';
$qris_file = $set_global['qris_image'] ?? 'qris.jpg';

// 3. Logika Hapus Kegiatan
if(isset($_GET['hapus_kegiatan'])) {
    $id_h = mysqli_real_escape_string($conn, $_GET['hapus_kegiatan']);
    $query_hapus = mysqli_query($conn, "DELETE FROM jenis_kegiatan WHERE id_jenis='$id_h'");
    
    if($query_hapus) {
        echo "<script>alert('Kegiatan berhasil dihapus!'); window.location.href='dashboard.php?page=settings';</script>";
    } else {
        echo "<script>alert('Gagal menghapus! Data mungkin sedang digunakan di tabel pengajuan.'); window.location.href='dashboard.php?page=settings';</script>";
    }
}

// 4. Logika Simpan Pengaturan (Tarif & Global)
if(isset($_POST['save_settings'])) {
    $wa = mysqli_real_escape_string($conn, $_POST['wa_admin']);
    if(!empty($_FILES['qris']['name'])) {
        $file_name = $_FILES['qris']['name'];
        move_uploaded_file($_FILES['qris']['tmp_name'], "../assets/img/" . $file_name);
        mysqli_query($conn, "UPDATE settings SET wa_admin='$wa', qris_image='$file_name' WHERE id=1");
    } else {
        mysqli_query($conn, "UPDATE settings SET wa_admin='$wa' WHERE id=1");
    }
    echo "<script>alert('Pengaturan disimpan!'); window.location.href='dashboard.php?page=settings';</script>";
}

if(isset($_POST['add_kegiatan'])) {
    $nama_keg = mysqli_real_escape_string($conn, $_POST['nama_kegiatan']);
    $harga_keg = $_POST['harga_perhari'];
    mysqli_query($conn, "INSERT INTO jenis_kegiatan (nama_kegiatan, harga_perhari) VALUES ('$nama_keg', '$harga_keg')");
    header("Location: dashboard.php?page=settings");
}

// 5. Logika Update Status (Disetujui, Ditolak, Lunas)
if(isset($_POST['proses_lunas'])) {
    $id = $_POST['id_pengajuan'];
    $filename = $_FILES['bukti_foto']['name'];
    $nama_baru = "bukti_" . $id . "_" . time() . ".jpg";
    move_uploaded_file($_FILES['bukti_foto']['tmp_name'], "../assets/img/" . $nama_baru);
    mysqli_query($conn, "UPDATE pengajuan SET status='Lunas', bukti_bayar='$nama_baru' WHERE id='$id'");
    header("Location: dashboard.php?page=surat_keluar");
}

if(isset($_GET['aksi']) && isset($_GET['id'])){
    $id = $_GET['id']; 
    $status = $_GET['aksi']; 
    $catatan = isset($_GET['catatan']) ? mysqli_real_escape_string($conn, $_GET['catatan']) : '';
    mysqli_query($conn, "UPDATE pengajuan SET status='$status', catatan_tolak='$catatan' WHERE id='$id'");
    header("Location: dashboard.php?page=" . $page);
}

// 6. Statistik (UPDATE: Disesuaikan dengan filter bulan & tahun agar sinkron dengan tabel)
$filter_stats = " AND MONTH(tanggal_pinjam) = '$f_bulan' AND YEAR(tanggal_pinjam) = '$f_tahun'";
$c_masuk  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengajuan WHERE status='Pending' $filter_stats"));
$c_total  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengajuan WHERE 1=1 $filter_stats"));
$c_lunas  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengajuan WHERE status='Lunas' $filter_stats"));

// 7. Data Kalender
$events = [];
$res_cal = mysqli_query($conn, "SELECT nama_peminjam, keperluan, tanggal_pinjam, tanggal_selesai, status FROM pengajuan WHERE status IN ('Disetujui', 'Lunas')");
while($row = mysqli_fetch_assoc($res_cal)) {
    $events[] = [
        'title' => $row['nama_peminjam'] . " (" . $row['keperluan'] . ")",
        'start' => $row['tanggal_pinjam'],
        'end'   => date('Y-m-d', strtotime($row['tanggal_selesai'] . ' +1 day')),
        'color' => ($row['status'] == 'Lunas') ? '#10b981' : '#3b82f6' 
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sporta UMB - Central Station</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <style>
        :root { 
            --sidebar-bg: #0f172a; 
            --primary: #4f46e5; 
            --success: #10b981; 
            --danger: #ef4444; 
            --warning: #f59e0b; 
            --slate: #64748b;
            --light-bg: #f1f5f9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--light-bg); 
            display: flex; 
            color: #1e293b; 
            min-height: 100vh;
        }
        
        /* Sidebar Modern */
        .sidebar { 
            width: 280px; 
            background: var(--sidebar-bg); 
            color: white; 
            height: 100vh; 
            position: fixed; 
            padding: 30px 20px; 
            display: flex; 
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand { 
            font-size: 1.6rem; 
            font-weight: 800; 
            color: #fff; 
            margin-bottom: 40px; 
            text-align: center;
            letter-spacing: -1px;
        }

        .sidebar-brand span { color: var(--primary); }

        .nav-link { 
            color: #94a3b8; 
            text-decoration: none; 
            padding: 14px 18px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            border-radius: 14px; 
            margin-bottom: 6px; 
            transition: 0.3s all cubic-bezier(0.4, 0, 0.2, 1); 
            font-weight: 600;
            font-size: 14px;
        }

        .nav-link i { font-size: 18px; width: 24px; text-align: center; }

        .nav-link:hover { background: rgba(255,255,255,0.05); color: white; transform: translateX(5px); }
        .nav-link.active { background: var(--primary); color: white; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4); }

        .main { margin-left: 280px; width: calc(100% - 280px); padding: 40px; }
        
        /* Header Title Section */
        .page-header { margin-bottom: 35px; }
        .page-header h1 { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }

        /* Stats Dashboard */
        .grid-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 35px; }
        .stat-card { 
            background: white; 
            padding: 24px; 
            border-radius: 24px; 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            display: flex; 
            align-items: center; 
            gap: 20px; 
            transition: 0.3s;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }
        .stat-icon { 
            width: 60px; height: 60px; border-radius: 18px; 
            display: flex; align-items: center; justify-content: center; font-size: 24px; 
        }

        /* Table Design */
        .card-table { 
            background: white; 
            border-radius: 24px; 
            border: 1px solid #e2e8f0; 
            overflow: hidden; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04); 
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 18px 24px; text-align: left; font-size: 11px; color: var(--slate); text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; border-bottom: 1px solid #e2e8f0; }
        td { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }

        /* Badges & Buttons */
        .badge { padding: 6px 12px; border-radius: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
        .bg-pending { background: #fff7ed; color: #c2410c; }
        .bg-disetujui { background: #e0e7ff; color: #4338ca; }
        .bg-lunas { background: #dcfce7; color: #15803d; }
        .bg-ditolak { background: #fee2e2; color: #b91c1c; }

        .btn { padding: 10px 18px; border-radius: 12px; font-weight: 700; cursor: pointer; border: none; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; }
        .btn-wa { background: #128c7e; color: white; }
        .btn-wa:hover { background: #075e54; }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-primary { background: var(--primary); color: white; }

        /* Modal styling */
        .modal-overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.8); z-index:999; justify-content:center; align-items:center; backdrop-filter: blur(8px); animation: fadeIn 0.3s ease; }
        .modal-card { background:white; padding:40px; border-radius:32px; max-width:450px; width:90%; text-align:center; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
        
        /* Form Inputs */
        select, input[type="text"], input[type="number"] {
            border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px; outline: none; transition: 0.3s; font-family: inherit;
        }
        select:focus, input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* Filter Section Styling */
        .filter-container {
            background: white; padding: 20px 25px; border-radius: 20px; border: 1px solid #e2e8f0; margin-bottom: 25px;
            display: flex; align-items: center; justify-content: space-between;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">SPORTA<span>UMB</span></div>
        <nav style="flex-grow:1">
            <a href="dashboard.php?page=home" class="nav-link <?= ($page=='home')?'active':'' ?>"><i class="fa-solid fa-grid-2"></i> Dashboard</a>
            <a href="dashboard.php?page=kalender" class="nav-link <?= ($page=='kalender')?'active':'' ?>"><i class="fa-solid fa-calendar-week"></i> Kalender</a>
            <div style="margin: 20px 10px 10px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 1px;">Manajemen</div>
            <a href="dashboard.php?page=surat_masuk" class="nav-link <?= ($page=='surat_masuk')?'active':'' ?>">
                <i class="fa-solid fa-inbox"></i> Surat Masuk 
                <?php if($c_masuk > 0): ?><span style="background:var(--danger);color:white;padding:2px 8px;border-radius:8px;font-size:10px;margin-left:auto;"><?= $c_masuk ?></span><?php endif; ?>
            </a>
            <a href="dashboard.php?page=surat_keluar" class="nav-link <?= ($page=='surat_keluar')?'active':'' ?>"><i class="fa-solid fa-archive"></i> Arsip Data</a>
            <a href="dashboard.php?page=settings" class="nav-link <?= ($page=='settings')?'active':'' ?>"><i class="fa-solid fa-sliders"></i> Pengaturan</a>
        </nav>
        <a href="logout.php" class="nav-link" style="color:#fb7185" onclick="return confirm('Logout dari sistem?')"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </aside>

    <main class="main">
        <?php if($page == 'home'): ?>
            <div class="page-header">
                <h1>Overview Data 📊</h1>
                <p style="color:var(--slate)">Pantau ringkasan peminjaman periode ini.</p>
            </div>
            
            <div class="grid-stats">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #eef2ff; color: var(--primary);"><i class="fa-solid fa-layer-group"></i></div>
                    <div><div style="font-size:12px; font-weight:700; color:var(--slate)">TOTAL DATA</div><span style="font-size:28px; font-weight:800;"><?= $c_total ?></span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff7ed; color: var(--warning);"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div><div style="font-size:12px; font-weight:700; color:var(--slate)">PENDING</div><span style="font-size:28px; font-weight:800;"><?= $c_masuk ?></span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #ecfdf5; color: var(--success);"><i class="fa-solid fa-circle-check"></i></div>
                    <div><div style="font-size:12px; font-weight:700; color:var(--slate)">LUNAS</div><span style="font-size:28px; font-weight:800;"><?= $c_lunas ?></span></div>
                </div>
            </div>

        <?php elseif($page == 'kalender'): ?>
            <div class="page-header">
                <h1>🗓️ Kalender Jadwal</h1>
            </div>
            <div id='calendar' style="background:white; padding:30px; border-radius:24px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);"></div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                        initialView: 'dayGridMonth', 
                        locale: 'id', 
                        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
                        events: <?= json_encode($events) ?>,
                        eventBorderColor: 'transparent'
                    });
                    calendar.render();
                });
            </script>

        <?php elseif($page == 'settings'): ?>
            <div class="page-header"><h1>⚙️ Konfigurasi Sistem</h1></div>
            <div style="display:flex; gap:25px;">
                <div class="card-table" style="padding:30px; flex:1;">
                    <h3 style="margin-bottom:20px;">Global Settings</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <label style="font-size:12px; font-weight:800; color:var(--slate);">WHATSAPP ADMIN (628...)</label>
                        <input type="text" name="wa_admin" value="<?= $wa_admin_umb ?>" style="width:100%; margin:10px 0 20px;">
                        
                        <label style="font-size:12px; font-weight:800; color:var(--slate);">QRIS PEMBAYARAN</label>
                        <div style="background:#f8fafc; border:2px dashed #e2e8f0; padding:20px; border-radius:15px; margin:10px 0; text-align:center;">
                            <img src="../assets/img/<?= $qris_file ?>" style="height:100px; margin-bottom:10px; border-radius:5px;"><br>
                            <input type="file" name="qris" style="font-size:12px;">
                        </div>
                        <button type="submit" name="save_settings" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:10px;">Simpan Perubahan</button>
                    </form>
                </div>
                <div class="card-table" style="padding:30px; flex:1.5;">
                    <h3 style="margin-bottom:20px;">Tarif Layanan Gedung</h3>
                    <form method="POST" style="display:flex; gap:12px; margin-bottom:25px; background:#f1f5f9; padding:15px; border-radius:15px;">
                        <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan" required style="flex:2;">
                        <input type="number" name="harga_perhari" placeholder="Rp /Hari" required style="flex:1;">
                        <button type="submit" name="add_kegiatan" class="btn btn-success"><i class="fa-solid fa-plus"></i></button>
                    </form>
                    <table>
                        <thead><tr><th>Jenis Kegiatan</th><th>Harga Per Hari</th><th style="text-align:right">Opsi</th></tr></thead>
                        <tbody>
                            <?php 
                            $tk = mysqli_query($conn, "SELECT * FROM jenis_kegiatan");
                            while($rk = mysqli_fetch_assoc($tk)): ?>
                            <tr>
                                <td style="font-weight:600;"><?= $rk['nama_kegiatan'] ?></td>
                                <td style="color:var(--primary); font-weight:700;">Rp <?= number_format($rk['harga_perhari'],0,',','.') ?></td>
                                <td style="text-align:right">
                                    <a href="dashboard.php?page=settings&hapus_kegiatan=<?= $rk['id_jenis'] ?>" onclick="return confirm('Hapus tarif ini?')" style="color:var(--danger); font-size:16px;"><i class="fa-solid fa-trash-can"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php else: ?>
            <div class="page-header">
                <h1><?= ($page == 'surat_masuk') ? '📥 Registrasi Masuk' : '📂 Arsip Reservasi' ?></h1>
            </div>

            <div class="filter-container">
                <form method="GET" action="dashboard.php" style="display: flex; gap: 15px; align-items: flex-end;">
                    <input type="hidden" name="page" value="<?= $page ?>">
                    <div>
                        <label style="display:block; font-size:10px; font-weight:800; color:var(--slate); margin-bottom:5px;">BULAN</label>
                        <select name="bulan" style="width:160px;">
                            <?php
                            $bulan_indo = ["01"=>"Januari", "02"=>"Februari", "03"=>"Maret", "04"=>"April", "05"=>"Mei", "06"=>"Juni", "07"=>"Juli", "08"=>"Agustus", "09"=>"September", "10"=>"Oktober", "11"=>"November", "12"=>"Desember"];
                            foreach($bulan_indo as $m => $nama): ?>
                                <option value="<?= $m ?>" <?= ($f_bulan == $m)?'selected':'' ?>><?= $nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:10px; font-weight:800; color:var(--slate); margin-bottom:5px;">TAHUN</label>
                        <select name="tahun" style="width:110px;">
                            <?php for($y=date('Y'); $y>=2024; $y--): ?>
                                <option value="<?= $y ?>" <?= ($f_tahun == $y)?'selected':'' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Terapkan</button>
                    <a href="export_excel.php?bulan=<?= $f_bulan ?>&tahun=<?= $f_tahun ?>&status=<?= ($page == 'surat_masuk') ? 'Pending' : 'Arsip' ?>" class="btn" style="background:#16a34a; color:white;">
                        <i class="fa-solid fa-file-excel"></i> Export Excel
                    </a>
                </form>

                <button onclick="document.getElementById('modalQRIS').style.display='flex'" class="btn" style="background:white; border:1px solid #e2e8f0; font-weight:700;">
                    <i class="fa-solid fa-qrcode"></i> QRIS Aktif
                </button>
            </div>

            <div class="card-table">
                <table>
                    <thead>
                        <tr>
                            <th>Identitas Peminjam</th>
                            <th>Keperluan Acara</th>
                            <th>Jadwal Pelaksanaan</th>
                            <th>Estimasi Biaya</th>
                            <th>Status</th>
                            <th style="text-align:center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $st_filter = ($page == 'surat_masuk') ? "status='Pending'" : "status != 'Pending'";
                        $query_filter = "SELECT * FROM pengajuan WHERE $st_filter AND MONTH(tanggal_pinjam) = '$f_bulan' AND YEAR(tanggal_pinjam) = '$f_tahun' ORDER BY id DESC";
                        $res = mysqli_query($conn, $query_filter);

                        while($d = mysqli_fetch_array($res)){
                            $wa_number = preg_replace('/[^0-9]/', '', $d['no_wa']);
                            if(substr($wa_number,0,1) == '0') $wa_number = '62'.substr($wa_number,1);
                            
                            $msg = "Halo *" . $d['nama_peminjam'] . "*,\n\n";
                            if($d['status'] == 'Pending') $msg .= "Pengajuan Sportatorium Anda untuk *" . $d['keperluan'] . "* sedang kami proses.";
                            elseif($d['status'] == 'Disetujui') $msg .= "Selamat! Pengajuan Anda *DISETUJUI*. Silakan lakukan pembayaran sesuai estimasi Rp " . number_format($d['harga_estimasi'],0,',','.');
                            elseif($d['status'] == 'Lunas') $msg .= "Pembayaran DITERIMA. Jadwal Anda sudah terkunci di sistem.";
                            elseif($d['status'] == 'Ditolak') $msg .= "Mohon maaf, pengajuan Anda *DITOLAK*. Alasan: " . $d['catatan_tolak'];
                            $wa_link = "https://wa.me/$wa_number?text=" . urlencode($msg);
                        ?>
                        <tr>
                            <td>
                                <div style="font-weight:700; color:#0f172a;"><?= $d['nama_peminjam'] ?></div>
                                <div style="font-size:12px; color:var(--primary); font-weight:600;"><?= $d['organisasi'] ?></div>
                                <div style="font-size:11px; color:var(--slate);"><i class="fa-solid fa-phone" style="font-size:10px;"></i> <?= $d['no_wa'] ?></div>
                            </td>
                            <td><div style="font-weight:600;"><?= $d['keperluan'] ?></div></td>
                            <td>
                                <div style="font-weight:600; font-size:13px;"><?= date('d M Y', strtotime($d['tanggal_pinjam'])) ?></div>
                                <div style="font-size:11px; color:var(--slate);"><?= substr($d['jam_mulai'],0,5) ?> - <?= substr($d['jam_selesai'],0,5) ?> WIB</div>
                            </td>
                            <td><div style="color:#0369a1; font-weight:800;">Rp <?= number_format($d['harga_estimasi'],0,',','.') ?></div></td>
                            <td><span class="badge bg-<?= strtolower($d['status']) ?>"><?= $d['status'] ?></span></td>
                            <td>
                                <div style="display:flex; gap:8px; justify-content:center;">
                                    <a href="<?= $wa_link ?>" target="_blank" class="btn btn-wa" title="Hubungi via WA"><i class="fa-brands fa-whatsapp"></i></a>
                                    <?php if($d['status'] == 'Pending'): ?>
                                        <a href="dashboard.php?page=surat_masuk&aksi=Disetujui&id=<?= $d['id'] ?>" class="btn btn-success" onclick="return confirm('Setujui pengajuan ini?')"><i class="fa-solid fa-check"></i></a>
                                        <button onclick="tolak(<?= $d['id'] ?>)" class="btn btn-danger"><i class="fa-solid fa-xmark"></i></button>
                                    <?php elseif($d['status'] == 'Disetujui'): ?>
                                        <button onclick="bukaModalLunas(<?= $d['id'] ?>, '<?= $d['nama_peminjam'] ?>')" class="btn btn-primary"><i class="fa-solid fa-wallet"></i> Lunas</button>
                                    <?php elseif($d['status'] == 'Lunas'): ?>
                                        <a href="../assets/img/<?= $d['bukti_bayar'] ?>" target="_blank" class="btn" style="background:#f1f5f9; color:#475569;"><i class="fa-solid fa-receipt"></i></a>
                                        <a href="../print.php?id=<?= $d['id'] ?>" target="_blank" class="btn btn-primary"><i class="fa-solid fa-print"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <div id="modalLunas" class="modal-overlay">
        <div class="modal-card">
            <div style="width:70px; height:70px; background:#f0fdf4; color:#10b981; border-radius:100%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; font-size:30px;"><i class="fa-solid fa-money-bill-transfer"></i></div>
            <h3>Konfirmasi Pembayaran</h3>
            <p id="txt_nama" style="font-weight:700; color:var(--primary); margin:10px 0 25px;"></p>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_pengajuan" id="id_lunas">
                <div style="text-align:left; margin-bottom:20px;">
                    <label style="font-size:12px; font-weight:800; color:var(--slate);">UNGGAH BUKTI TRANSFER</label>
                    <input type="file" name="bukti_foto" required style="width:100%; margin-top:8px; border:1px solid #ddd; padding:10px; border-radius:10px;">
                </div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" name="proses_lunas" class="btn btn-success" style="flex:1; justify-content:center; padding:15px;">Simpan Status Lunas</button>
                    <button type="button" onclick="tutupModal()" class="btn" style="background:#f1f5f9; color:#475569;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalQRIS" class="modal-overlay">
        <div class="modal-card" style="max-width:380px;">
            <h3 style="margin-bottom:20px;">QRIS Penagihan</h3>
            <img src="../assets/img/<?= $qris_file ?>" style="width: 100%; border-radius: 20px; border: 1px solid #eee; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <div style="display: flex; gap: 10px;">
                <a href="../assets/img/<?= $qris_file ?>" download="QRIS_SPORTA.png" class="btn btn-primary" style="flex:1; justify-content:center;"><i class="fa-solid fa-download"></i> Simpan</a>
                <button onclick="document.getElementById('modalQRIS').style.display='none'" class="btn" style="background:#f1f5f9; flex:1; justify-content:center;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function tolak(id) {
            let alasan = prompt("Masukkan alasan penolakan untuk dikirim ke WhatsApp:");
            if (alasan) window.location.href = `dashboard.php?page=surat_masuk&aksi=Ditolak&id=${id}&catatan=${alasan}`;
        }
        function bukaModalLunas(id, nama) {
            document.getElementById('modalLunas').style.display = 'flex';
            document.getElementById('id_lunas').value = id;
            document.getElementById('txt_nama').innerText = nama;
        }
        function tutupModal() { document.getElementById('modalLunas').style.display = 'none'; }
        
        window.onclick = function(event) {
            if (event.target.className === 'modal-overlay') {
                event.target.style.display = "none";
            }
        }
    </script>
</body>
</html>