<?php
$conn = mysqli_connect("localhost", "root", "", "db_sportatorium");
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
$query = mysqli_query($conn, "SELECT * FROM pengajuan WHERE id='$id'");
$d = mysqli_fetch_array($query);

if (!$d) { echo "Data tidak ditemukan."; exit; }

// Logika Format Tanggal & Jam
$tgl_m = date('d F Y', strtotime($d['tanggal_pinjam']));
$tgl_s = date('d F Y', strtotime($d['tanggal_selesai']));
$jadwal = ($d['tanggal_pinjam'] == $d['tanggal_selesai']) ? $tgl_m : "$tgl_m s/d $tgl_s";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Surat - <?= $d['nama_peminjam'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Tampilan UI di Layar */
        body { 
            background: #f1f5f9; 
            margin: 0; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
        }
        
        .toolbar { 
            width: 100%; 
            background: #0f172a; 
            padding: 15px 0; 
            display: flex; 
            justify-content: center; 
            gap: 15px; 
            position: sticky; 
            top: 0; 
            z-index: 999; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn { 
            padding: 10px 24px; 
            border-radius: 10px; 
            border: none; 
            font-weight: 700; 
            cursor: pointer; 
            text-decoration: none; 
            font-size: 14px;
            display: inline-flex; 
            align-items: center; 
            gap: 10px;
            transition: 0.3s;
        }
        .btn-print { background: #4f46e5; color: white; }
        .btn-print:hover { background: #4338ca; transform: translateY(-2px); }
        .btn-back { background: #334155; color: white; }
        .btn-back:hover { background: #1e293b; }

        /* Tampilan Kertas (Simulasi A4) */
        .paper { 
            background: white; 
            width: 210mm; 
            min-height: 297mm; 
            padding: 25mm 20mm; 
            margin: 40px 0; 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            box-sizing: border-box; 
            font-family: "Times New Roman", Times, serif; 
            color: #000;
            position: relative;
        }

        .kop-surat { 
            border-bottom: 3.5px double #000; 
            padding-bottom: 15px; 
            margin-bottom: 30px; 
            text-align: center; 
        }
        .kop-surat h2 { margin: 0; font-size: 20px; text-transform: uppercase; font-weight: bold; }
        .kop-surat h3 { margin: 3px 0; font-size: 17px; text-transform: uppercase; font-weight: bold; }
        .kop-surat p { margin: 2px 0; font-size: 11pt; }
        
        .judul-surat { text-align: center; margin-bottom: 35px; }
        .judul-surat h4 { margin: 0; text-decoration: underline; text-transform: uppercase; font-size: 16px; font-weight: bold; }
        .judul-surat p { margin: 5px 0; font-size: 11pt; }
        
        .isi-surat { margin-bottom: 30px; text-align: justify; line-height: 1.5; font-size: 12pt; }
        .tabel-data { margin: 20px 0 25px 30px; width: 90%; }
        .tabel-data td { padding: 6px 5px; vertical-align: top; font-size: 12pt; }
        
        .ttd-container { 
            float: right; 
            width: 280px; 
            margin-top: 20px; 
            text-align: center; 
            font-size: 12pt;
        }
        
        .qr-section {
            margin: 15px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .qr-label {
            font-size: 8pt;
            color: #444;
            margin-top: 5px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Pengaturan Cetak Spesifik */
        @media print {
            @page { size: A4; margin: 15mm; }
            .toolbar, .btn, .no-print { display: none !important; }
            body { background: white; padding: 0; margin: 0; }
            .paper { 
                margin: 0; 
                box-shadow: none; 
                width: 100%; 
                padding: 0; 
            }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a href="admin/dashboard.php?page=surat_keluar" class="btn btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <button onclick="window.print()" class="btn btn-print">
            <i class="fa-solid fa-print"></i> Cetak Surat Sekarang
        </button>
    </div>

    <div class="paper">
        <div class="kop-surat">
            <h2>Universitas Muhammadiyah Bengkulu</h2> 
            <h3>Gedung Sportatorium</h3> 
            <p>Kampus IV, Jl. Adam Malik KM 8.5, Sidomulyo, Gading Cempaka, Kota Bengkulu, 38229</p> 
            <p>Email: ft-informatika@umb.ac.id &nbsp;&nbsp;&bull;&nbsp;&nbsp; Web: ft-informatika.umb.ac.id</p> 
        </div>

        <div class="judul-surat">
            <h4>Surat Keterangan Izin Penggunaan Gedung</h4>
            <p>Nomor: <?= str_pad($d['id'], 4, '0', STR_PAD_LEFT) ?>-KET/SPRT/FT/UMB/<?= date('Y') ?></p>
        </div>

        <div class="isi-surat">
            <p>Yang bertandatangan di bawah ini, pengelola Sportatorium Universitas Muhammadiyah Bengkulu menerangkan bahwa:</p>
            
            <table class="tabel-data">
                <tr>
                    <td width="180">Nama Peminjam</td>
                    <td>: <strong><?= $d['nama_peminjam'] ?></strong></td>
                </tr>
                <tr>
                    <td>Organisasi/Instansi</td>
                    <td>: <?= $d['organisasi'] ?></td>
                </tr>
                <tr>
                    <td>Nama Kegiatan</td>
                    <td>: <?= $d['keperluan'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Pelaksanaan</td>
                    <td>: <?= $jadwal ?></td>
                </tr>
                <tr>
                    <td>Waktu Penggunaan</td>
                    <td>: <?= date('H:i', strtotime($d['jam_mulai'])) ?> - <?= date('H:i', strtotime($d['jam_selesai'])) ?> WIB</td>
                </tr>
            </table>

            <p>Telah diberikan izin untuk menggunakan fasilitas Gedung Sportatorium UMB sesuai dengan jadwal di atas. Pihak peminjam diwajibkan untuk menjaga ketertiban, keamanan, serta kebersihan gedung selama kegiatan berlangsung.</p>
            <p>Demikianlah surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
        </div>

        <div class="ttd-container">
            <p>Bengkulu, <?= date('d F Y') ?></p>
            <p>Ka. Prodi Teknik Informatika,</p>
            
            <?php 
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
            $url_validasi = $protocol . $_SERVER['HTTP_HOST'] . "/sporta1/validasi.php?id=" . $d['id'];
            
            // API QR Code (QuickChart) dengan setting lebih tajam
            $qr_api = "https://quickchart.io/qr?text=" . urlencode($url_validasi) . "&size=130&margin=1";
            ?>
            
            <div class="qr-section">
                <img src="<?= $qr_api ?>" alt="QR Code Validasi" style="width: 110px; height: 110px; border: 1px solid #ddd; padding: 3px;">
                <span class="qr-label">Scan to Verify Original Document</span>
            </div>

            <p><strong><u>Yuza Reswan, S.Kom, M.Kom</u></strong></p>
            <p>NP. 00000000000 </p>
        </div>
        
        <div style="clear: both;"></div>
    </div>

</body>
</html>