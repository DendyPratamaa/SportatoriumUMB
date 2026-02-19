<?php
// 1. KONEKSI DATABASE (Langsung di sini agar pasti terhubung)
$conn = mysqli_connect("localhost", "root", "", "db_sportatorium");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. AMBIL FILTER DARI URL (Gunakan null coalescing ?? agar tidak error Undefined)
$f_bulan = $_GET['bulan'] ?? date('m');
$f_tahun = $_GET['tahun'] ?? date('Y');
$page_asal = $_GET['status'] ?? 'arsip'; // Mengambil parameter status/page

// 3. SETTING HEADER EXCEL
$filename = "Laporan_Sportatorium_" . $f_bulan . "_" . $f_tahun . ".xls";
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$filename");
?>

<center>
    <h2>DATA PENGAJUAN SPORTATORIUM</h2>
    <h4>Periode: <?= $f_bulan ?> - <?= $f_tahun ?></h4>
</center>

<table border="1">
    <thead>
        <tr style="background-color: #e2e8f0;">
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Organisasi/Instansi</th>
            <th>No WA</th>
            <th>Keperluan</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Selesai</th>
            <th>Jam</th>
            <th>Harga Estimasi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // 4. LOGIKA FILTER STATUS
        $st_filter = ($page_asal == 'surat_masuk') ? "status='Pending'" : "status != 'Pending'";
        
        $no = 1;
        $query = "SELECT * FROM pengajuan 
                  WHERE $st_filter 
                  AND MONTH(tanggal_pinjam) = '$f_bulan' 
                  AND YEAR(tanggal_pinjam) = '$f_tahun' 
                  ORDER BY id DESC";
        
        $res = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($res) > 0) {
            while($d = mysqli_fetch_array($res)){
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['nama_peminjam'] ?></td>
                <td><?= $d['organisasi'] ?></td>
                <td>'<?= $d['no_wa'] ?></td>
                <td><?= $d['keperluan'] ?></td>
                <td><?= date('d/m/Y', strtotime($d['tanggal_pinjam'])) ?></td>
                <td><?= date('d/m/Y', strtotime($d['tanggal_selesai'])) ?></td>
                <td><?= substr($d['jam_mulai'],0,5) ?> - <?= substr($d['jam_selesai'],0,5) ?></td>
                <td><?= number_format($d['harga_estimasi'], 0, ',', '.') ?></td>
                <td><?= $d['status'] ?></td>
            </tr>
            <?php 
            } 
        } else {
            echo "<tr><td colspan='10' align='center'>Tidak ada data ditemukan</td></tr>";
        }
        ?>
    </tbody>
</table>