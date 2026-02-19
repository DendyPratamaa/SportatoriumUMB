<?php
// --- LOGIKA SETTING GLOBAL (BAWAAN) ---
$set = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));

if(isset($_POST['save_settings'])) {
    $wa = $_POST['wa_admin'];
    $nama = $_POST['nama_admin'];
    
    if(!empty($_POST['new_pass'])) {
        $pass = md5($_POST['new_pass']); 
        mysqli_query($conn, "UPDATE admin SET password='$pass'");
    }

    if(!empty($_FILES['qris']['name'])) {
        $file_name = $_FILES['qris']['name'];
        $tmp_name = $_FILES['qris']['tmp_name'];
        move_uploaded_file($tmp_name, "../assets/img/" . $file_name);
        mysqli_query($conn, "UPDATE settings SET qris_image='$file_name' WHERE id=1");
    }

    mysqli_query($conn, "UPDATE settings SET wa_admin='$wa', nama_admin='$nama' WHERE id=1");
    echo "<script>alert('Pengaturan Berhasil Disimpan!'); window.location.href='dashboard.php?page=settings';</script>";
}

// --- LOGIKA BARU: TAMBAH JENIS KEGIATAN ---
if(isset($_POST['add_kegiatan'])) {
    $nama_keg = mysqli_real_escape_string($conn, $_POST['nama_kegiatan']);
    $harga_keg = $_POST['harga_perhari'];
    
    mysqli_query($conn, "INSERT INTO jenis_kegiatan (nama_kegiatan, harga_perhari) VALUES ('$nama_keg', '$harga_keg')");
    echo "<script>window.location.href='dashboard.php?page=settings';</script>";
}

// --- LOGIKA BARU: HAPUS JENIS KEGIATAN ---
if(isset($_GET['hapus_kegiatan'])) {
    $id = $_GET['hapus_kegiatan'];
    mysqli_query($conn, "DELETE FROM jenis_kegiatan WHERE id_jenis='$id'");
    echo "<script>window.location.href='dashboard.php?page=settings';</script>";
}
?>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    
    <div style="background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; flex: 1; min-width: 350px;">
        <h2 style="margin-top:0">⚙️ Pengaturan Sistem</h2>
        <form method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <label>Nama Admin</label>
                <input type="text" name="nama_admin" value="<?= $set['nama_admin'] ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
            </div>
            <div style="margin-bottom: 15px;">
                <label>WhatsApp Admin</label>
                <input type="text" name="wa_admin" value="<?= $set['wa_admin'] ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
            </div>
            <div style="margin-bottom: 15px;">
                <label>Ganti Password</label>
                <input type="password" name="new_pass" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
            </div>
            <div style="margin-bottom: 15px;">
                <label>Update QRIS</label><br>
                <input type="file" name="qris">
            </div>
            <button type="submit" name="save_settings" style="background: #3b82f6; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; width: 100%;">Simpan Perubahan</button>
        </form>
    </div>

    <div style="background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; flex: 1; min-width: 350px;">
        <h2 style="margin-top:0">💰 Tarif Kegiatan</h2>
        
        <form method="POST" style="margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 12px;">
            <p style="margin-top:0; font-weight: bold; font-size: 14px;">Tambah Kegiatan Baru</p>
            <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan (ex: Turnamen)" required style="width:100%; padding:8px; margin-bottom:10px; border-radius:6px; border:1px solid #ddd;">
            <input type="number" name="harga_perhari" placeholder="Harga per hari (Rp)" required style="width:100%; padding:8px; margin-bottom:10px; border-radius:6px; border:1px solid #ddd;">
            <button type="submit" name="add_kegiatan" style="background: #10b981; color: white; border: none; padding: 8px; border-radius: 6px; cursor: pointer; width: 100%;">+ Tambah Kegiatan</button>
        </form>

        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #f1f5f9;">
                    <th style="padding: 10px 5px;">Nama</th>
                    <th style="padding: 10px 5px;">Harga/Hari</th>
                    <th style="padding: 10px 5px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $res = mysqli_query($conn, "SELECT * FROM jenis_kegiatan ORDER BY id_jenis DESC");
                while($k = mysqli_fetch_assoc($res)): 
                ?>
                <tr style="border-bottom: 1px solid #f8fafc;">
                    <td style="padding: 10px 5px;"><?= $k['nama_kegiatan'] ?></td>
                    <td style="padding: 10px 5px;">Rp <?= number_format($k['harga_perhari'], 0, ',', '.') ?></td>
                    <td style="padding: 10px 5px;">
                        <a href="?page=settings&hapus_kegiatan=<?= $k['id_jenis'] ?>" 
                           onclick="return confirm('Hapus kegiatan ini?')" 
                           style="color: #ef4444; text-decoration: none; font-weight: bold;">✕</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>