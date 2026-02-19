<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mengatur zona waktu agar tidak terjadi error tanggal (Kemarin vs Hari ini)
date_default_timezone_set('Asia/Jakarta');

$conn = mysqli_connect("localhost", "root", "", "db_sportatorium");

// Ambil ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// Query data (mengambil semua status agar bisa menampilkan pesan khusus jika ditolak)
$query = mysqli_query($conn, "SELECT * FROM pengajuan WHERE id='$id'");
$d = mysqli_fetch_array($query);

// Nama Pejabat Penanda Tangan
$pejabat  = "Yuza Reswan, S.Kom., M.Kom.";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Verifikasi Sportatorium UMB</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; margin: 0; padding: 20px;
            display: flex; justify-content: center; align-items: center; min-height: 100vh;
        }
        
        .v-card { 
            background: white; width: 100%; max-width: 440px; 
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }

        .v-header {
            padding: 25px 20px; text-align: center;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
        }
        .v-header h1 { margin: 0; font-size: 16px; font-weight: 800; color: #1e3a8a; letter-spacing: 0.5px; }
        .v-header p { margin: 5px 0 0; font-size: 11px; color: #64748b; font-weight: 600; }

        .v-body { padding: 30px; }
        
        .status-badge {
            display: inline-block; padding: 6px 14px; border-radius: 6px;
            font-size: 11px; font-weight: 800; text-transform: uppercase;
            margin-bottom: 25px; letter-spacing: 1px;
        }
        .is-valid { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .is-invalid { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .info-box { text-align: left; }
        .info-label { font-size: 10px; color: #94a3b8; font-weight: 800; text-transform: uppercase; margin-bottom: 4px; display: block; }
        .info-value { font-size: 15px; font-weight: 600; color: #334155; margin-bottom: 18px; line-height: 1.4; display: block; }
        
        .divider { height: 1px; background: #f1f5f9; margin: 15px 0; }
        .pejabat-name { font-size: 14px; font-weight: 700; color: #1e3a8a; }

        .v-footer { 
            background: #f8fafc; padding: 15px; text-align: center; 
            font-size: 11px; color: #94a3b8; border-top: 1px solid #f1f5f9;
        }

        /* Styling Alasan Tolak */
        .reason-box {
            text-align: left; background: #fff1f2; padding: 15px; 
            border-radius: 10px; border: 1px solid #fecaca; margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="v-card">
        <div class="v-header">
            <h1>VERIFIKASI DOKUMEN DIGITAL</h1>
            <p>Sportatorium Universitas Muhammadiyah Bengkulu</p>
        </div>

        <div class="v-body" style="text-align: center;">
            <?php if($d && $d['status'] == 'Disetujui'): ?>
                <div class="status-badge is-valid">✓ Dokumen Terdaftar</div>
                
                <div class="info-box">
                    <span class="info-label">Peminjam</span>
                    <span class="info-value"><?= $d['nama_peminjam'] ?></span>

                    <span class="info-label">Nama Kegiatan</span>
                    <span class="info-value"><?= $d['keperluan'] ?></span>

                    <span class="info-label">Tanggal Pelaksanaan</span>
                    <span class="info-value"><?= date('d F Y', strtotime($d['tanggal_pinjam'])) ?></span>

                    <div class="divider"></div>

                    <span class="info-label">Penanggung Jawab</span>
                    <span class="pejabat-name"><?= $pejabat ?></span>
                </div>

                <p style="margin-top: 25px; font-size: 10px; color: #94a3b8;">
                    Divalidasi secara otomatis pada:<br>
                    <b><?= date('d/m/Y H:i:s') ?> WIB</b>
                </p>

            <?php elseif($d && $d['status'] == 'Ditolak'): ?>
                <div class="status-badge is-invalid">✕ Pengajuan Ditolak</div>
                
                <div class="reason-box">
                    <span style="font-size: 10px; color: #991b1b; font-weight: 800; text-transform: uppercase;">Alasan Penolakan:</span>
                    <p style="font-size: 14px; color: #b91c1c; font-weight: 600; margin-top: 5px; line-height: 1.5; margin-bottom: 0;">
                        "<?= $d['catatan_tolak'] ? $d['catatan_tolak'] : 'Data tidak sesuai dengan kriteria penggunaan gedung.'; ?>"
                    </p>
                </div>
                
                <p style="font-size: 12px; color: #64748b; margin-top: 20px;">
                    Silakan ajukan kembali melalui sistem atau hubungi admin untuk informasi lebih lanjut.
                </p>

            <?php else: ?>
                <div class="status-badge is-invalid">✕ Tidak Terverifikasi</div>
                <p style="font-size: 13px; color: #64748b; line-height: 1.6;">
                    Sistem tidak menemukan data yang valid untuk kode ini. Pastikan Anda melakukan scan pada surat resmi yang sudah disetujui.
                </p>
            <?php endif; ?>
        </div>

        <div class="v-footer">
            &copy; <?= date('Y') ?> Universitas Muhammadiyah Bengkulu
        </div>
    </div>

</body>
</html>