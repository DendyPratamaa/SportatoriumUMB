<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = mysqli_connect("localhost", "root", "", "db_sportatorium");

if (!$conn) { die("Koneksi Gagal: " . mysqli_connect_error()); }

// 1. Ambil daftar kegiatan
$list_kegiatan = mysqli_query($conn, "SELECT * FROM jenis_kegiatan ORDER BY nama_kegiatan ASC");

// 2. Ambil data booking untuk Kalender (Hanya Penanda)
$hari_ini = date('Y-m-d');
$events = [];
$res_cal = mysqli_query($conn, "SELECT tanggal_pinjam, tanggal_selesai FROM pengajuan 
                                WHERE status IN ('Disetujui', 'Lunas') 
                                AND tanggal_selesai >= '$hari_ini'");

while($row = mysqli_fetch_assoc($res_cal)) {
    $events[] = [
        'title' => 'TERISI',
        'start' => $row['tanggal_pinjam'],
        'end'   => date('Y-m-d', strtotime($row['tanggal_selesai'] . ' +1 day')),
        'display' => 'block', 
        'color' => '#ef4444', 
        'allDay' => true
    ];
}

$pesan = "";
// 3. Logika Simpan & Cek Bentrok
if(isset($_POST['kirim'])){
    $nama        = mysqli_real_escape_string($conn, $_POST['nama']);
    $wa          = mysqli_real_escape_string($conn, $_POST['no_wa']);
    $tgl_mulai   = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);
    $tgl_selesai = mysqli_real_escape_string($conn, $_POST['tanggal_selesai']);
    $jam_m       = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_s       = mysqli_real_escape_string($conn, $_POST['jam_selesai']);
    $organisasi  = mysqli_real_escape_string($conn, $_POST['organisasi']);
    $keperluan   = mysqli_real_escape_string($conn, $_POST['keperluan']); 
    $total_harga = $_POST['total_harga_input'];

    if($tgl_selesai < $tgl_mulai) {
        $pesan = "<div class='alert error'>⚠️ GAGAL: Tanggal selesai tidak boleh sebelum tanggal mulai!</div>";
    } else {
        $query_cek = "SELECT id FROM pengajuan 
                      WHERE status IN ('Disetujui', 'Lunas') 
                      AND ('$tgl_mulai' <= tanggal_selesai AND '$tgl_selesai' >= tanggal_pinjam)";
        
        $cek_bentrok = mysqli_query($conn, $query_cek);

        if(mysqli_num_rows($cek_bentrok) > 0) {
            $pesan = "<div class='alert error'>⚠️ GAGAL: Tanggal tersebut sudah dibooking orang lain.</div>";
        } else {
            $query = "INSERT INTO pengajuan (nama_peminjam, no_wa, tanggal_pinjam, tanggal_selesai, jam_mulai, jam_selesai, organisasi, keperluan, status, harga_estimasi) 
                      VALUES ('$nama', '$wa', '$tgl_mulai', '$tgl_selesai', '$jam_m', '$jam_s', '$organisasi', '$keperluan', 'Pending', '$total_harga')";
                      
            if(mysqli_query($conn, $query)){
                $pesan = "<div class='alert success'>✨ Berhasil! Pengajuan terkirim. Tunggu konfirmasi Admin.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Sportatorium UMB</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <style>
        :root { 
            --primary: #4f46e5; 
            --primary-soft: #eef2ff;
            --dark: #0f172a;
            --slate: #64748b;
            --bg: #f8fafc; 
            --white: #ffffff;
            --danger: #ef4444; 
            --success: #10b981;
            --shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg); 
            color: var(--dark);
            padding: 40px 20px;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .main-container { 
            display: flex; 
            gap: 40px; 
            max-width: 1300px; 
            margin: 0 auto; 
            align-items: flex-start; 
        }

        /* Card Styling */
        .card { 
            background: var(--white); 
            padding: 35px; 
            border-radius: 24px; 
            box-shadow: var(--shadow); 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            width: 100%; 
            transition: transform 0.3s ease;
        }

        .col-form { flex: 1; position: sticky; top: 40px; }
        .col-calendar { flex: 1.4; }

        h2, h3 { 
            font-weight: 800; 
            letter-spacing: -1px; 
            margin-bottom: 10px;
            color: var(--dark);
        }

        p.subtitle { font-size: 14px; color: var(--slate); margin-bottom: 25px; }

        /* Form Controls */
        .form-group { margin-bottom: 20px; }
        
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-size: 12px; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            color: var(--slate); 
        }

        input, select, textarea { 
            width: 100%; 
            padding: 14px 16px; 
            border: 1.5px solid #e2e8f0; 
            border-radius: 14px; 
            font-size: 15px; 
            font-family: inherit;
            color: var(--dark);
            transition: all 0.3s ease;
            background: #fff;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-soft);
        }

        /* Modern Price Box */
        .price-box { 
            background: linear-gradient(135deg, var(--primary-soft) 0%, #f5f3ff 100%);
            padding: 25px; 
            border-radius: 18px; 
            text-align: center; 
            margin: 25px 0; 
            border: 1px solid rgba(79, 70, 229, 0.1);
        }

        .price-box span { font-size: 12px; font-weight: 800; color: var(--primary); letter-spacing: 1.5px; }
        .price-box h2 { font-size: 32px; margin: 5px 0 0 0; color: var(--primary); }

        /* Buttons */
        .btn-submit { 
            background: var(--primary); 
            color: white; 
            padding: 18px; 
            border: none; 
            border-radius: 16px; 
            width: 100%; 
            cursor: pointer; 
            font-weight: 700; 
            font-size: 16px;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.5);
            background: #4338ca;
        }

        .btn-back {
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            text-decoration: none; 
            color: var(--slate); 
            font-weight: 600; 
            font-size: 14px; 
            padding: 14px; 
            border: 1.5px solid #e2e8f0; 
            border-radius: 16px; 
            transition: 0.3s;
        }

        .btn-back:hover { background: #fff; color: var(--dark); border-color: var(--slate); }

        /* Calendar Customization */
        #calendar-user { 
            background: white; 
            padding: 20px; 
            border-radius: 24px; 
            border: 1px solid #e2e8f0;
        }

        .fc .fc-toolbar-title { font-weight: 800; font-size: 1.5rem; letter-spacing: -1px; }
        .fc .fc-button-primary { background: var(--primary); border: none; border-radius: 10px; font-weight: 600; text-transform: capitalize; }
        .fc .fc-daygrid-day.fc-day-today { background: var(--primary-soft); }

        /* Alerts */
        .alert { padding: 18px; border-radius: 16px; margin-bottom: 25px; text-align: center; font-weight: 700; font-size: 14px; }
        .success { background: #ecfdf5; color: #065f46; border: 1px solid #10b981; }
        .error { background: #fef2f2; color: #991b1b; border: 1px solid #ef4444; }

        @media (max-width: 1024px) {
            .main-container { flex-direction: column; }
            .col-form { position: static; order: 2; }
            .col-calendar { order: 1; }
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="col-calendar">
        <div class="card" style="margin-bottom: 25px; border-bottom: 4px solid var(--danger);">
            <h3>📅 Jadwal Penggunaan Gedung</h3>
            <p class="subtitle">Warna merah menandakan gedung telah terpesan dan tidak tersedia.</p>
            <div id="calendar-user"></div>
        </div>
    </div>

    <div class="col-form">
        <div class="card">
            <h2>Reservasi Gedung</h2>
            <p class="subtitle">Lengkapi formulir di bawah untuk pengajuan pinjam.</p>
            <?= $pesan ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Penanggung Jawab</label>
                    <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kegiatan</label>
                    <select name="id_jenis" id="id_jenis" required onchange="hitungHarga()">
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($row = mysqli_fetch_assoc($list_kegiatan)): ?>
                            <option value="<?= $row['id_jenis'] ?>" data-harga="<?= $row['harga_perhari'] ?>">
                                <?= $row['nama_kegiatan'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1">
                        <label>WhatsApp</label>
                        <input type="number" name="no_wa" placeholder="0812..." required>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Instansi</label>
                        <input type="text" name="organisasi" placeholder="Nama UKM/PT/Umum" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Detail Acara</label>
                    <textarea name="keperluan" rows="3" placeholder="Jelaskan secara singkat agenda Anda..." required></textarea>
                </div>

                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1">
                        <label>Check-in</label>
                        <input type="date" name="tanggal_mulai" id="tgl_mulai" min="<?= $hari_ini ?>" required onchange="hitungHarga()">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Check-out</label>
                        <input type="date" name="tanggal_selesai" id="tgl_selesai" min="<?= $hari_ini ?>" required onchange="hitungHarga()">
                    </div>
                </div>

                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" required>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" required>
                    </div>
                </div>

                <input type="hidden" name="total_harga_input" id="total_harga_input">
                
                <div class="price-box">
                    <span>ESTIMASI BIAYA</span>
                    <h2 id="display_harga">Rp 0</h2>
                </div>

                <button type="submit" name="kirim" class="btn-submit">Konfirmasi Reservasi</button>
                
                <a href="index.php" class="btn-back">
                    &larr; Kembali ke Beranda
                </a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar-user');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        events: <?= json_encode($events) ?>,
        headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
        height: 'auto',
        buttonText: { today: 'Hari Ini' }
    });
    calendar.render();
});

function hitungHarga() {
    const sel = document.getElementById('id_jenis');
    const opt = sel.options[sel.selectedIndex];
    const t1 = document.getElementById('tgl_mulai').value;
    const t2 = document.getElementById('tgl_selesai').value;
    const disp = document.getElementById('display_harga');
    const hid = document.getElementById('total_harga_input');

    if (opt.value && t1 && t2) {
        const d1 = new Date(t1);
        const d2 = new Date(t2);
        const diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
        if (diff > 0) {
            const total = diff * parseInt(opt.getAttribute('data-harga'));
            disp.innerText = "Rp " + total.toLocaleString('id-ID');
            hid.value = total;
        } else {
            disp.innerText = "Rentang Salah";
            hid.value = 0;
        }
    }
}
</script>
</body>
</html>