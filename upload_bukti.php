<?php
include 'admin/koneksi.php';
$pesan = "";

if (isset($_POST['upload'])) {
    $id = $_POST['id_pengajuan'];
    $file_name = $_FILES['bukti']['name'];
    $tmp_name = $_FILES['bukti']['tmp_name'];
    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
    
    // Rename file agar unik: bukti_ID_WAKTU.jpg
    $new_name = "bukti_" . $id . "_" . time() . "." . $ext;
    $folder = "assets/bukti_bayar/";

    if (!is_dir($folder)) mkdir($folder, 0777, true);

    if (move_uploaded_file($tmp_name, $folder . $new_name)) {
        mysqli_query($conn, "UPDATE pengajuan SET bukti_bayar='$new_name' WHERE id='$id'");
        $pesan = "<div style='color:green'>✨ Bukti berhasil diupload! Admin akan segera memverifikasi.</div>";
    }
}

$id_user = $_GET['id'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Bukti Bayar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        input { width: 100%; margin: 10px 0; padding: 10px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #25d366; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Upload Bukti Pembayaran</h3>
        <?= $pesan ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_pengajuan" value="<?= $id_user ?>">
            <label>Pilih Foto Bukti Transfer (JPG/PNG):</label>
            <input type="file" name="bukti" accept="image/*" required>
            <button type="submit" name="upload">Kirim Bukti Sekarang</button>
        </form>
    </div>
</body>
</html>