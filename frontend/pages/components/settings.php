<?php
include __DIR__ . "/../../../backend/connection.php";
require  __DIR__ . "/../../../backend/auth.php";
include __DIR__ . "/../../../backend/auth/getUserData.php";

$pesan_sukses = "";
$pesan_error = "";

$ambil_data = mysqli_query($connection, "SELECT * FROM users WHERE id = '$idUser'");
$siswa = mysqli_fetch_assoc($ambil_data);

if ($siswa['role'] === 'bendahara') {
    $link_kembali = "http://localhost/kas-kelas/frontend/pages/bendahara/main/dashboard/dashboard.php";
} else {
    $link_kembali = "http://localhost/kas-kelas/frontend/pages/siswa/main/dashboard/index.php";
}

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($connection, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($connection, $_POST['alamat_email']);
    $pass_baru = $_POST['password_baru'];
    
    $query_ubah = "UPDATE users SET name = '$nama', email = '$email'";

    if (!empty($pass_baru)) {
        $pass_acak = password_hash($pass_baru, PASSWORD_DEFAULT);
        $query_ubah .= ", password = '$pass_acak'";
    }

    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $lokasi_simpan = __DIR__ . "/../../assets/uploads/profiles/";
        
        if (!file_exists($lokasi_simpan)) {
            mkdir($lokasi_simpan, 0777, true);
        }

        $ekstensi = pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION);
        $nama_file_baru = "avatar_" . $idUser . "_" . time() . "." . $ekstensi;
        $tujuan_upload = $lokasi_simpan . $nama_file_baru;

        $format_boleh = ['jpg', 'jpeg', 'png', 'svg'];
        if (in_array(strtolower($ekstensi), $format_boleh)) {
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $tujuan_upload)) {
                $path_db = "../../assets/uploads/profiles/" . $nama_file_baru;
                $query_ubah .= ", img_profile = '$path_db'";
            } else {
                $pesan_error = "Gagal upload gambar ke folder.";
            }
        } else {
            $pesan_error = "Jenis file salah. Harus JPG, PNG, atau SVG.";
        }
    }

    $query_ubah .= " WHERE id = '$idUser'";

    if (empty($pesan_error)) {
        if (mysqli_query($connection, $query_ubah)) {
            $pesan_sukses = "Data profil berhasil diperbarui.";
            $ambil_data = mysqli_query($connection, "SELECT * FROM users WHERE id = '$idUser'");
            $siswa = mysqli_fetch_assoc($ambil_data);
        } else {
            $pesan_error = "Gagal mengubah data ke database: " . mysqli_error($connection);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 20px; }
        .box-konten { max-width: 500px; background: white; margin: 40px auto; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #4e73df; }
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-simpan { background-color: #4e73df; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-simpan:hover { background-color: #2e59d9; }
        .btn-kembali { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #858796; font-weight: 500; }
        .notif-sukses { background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; }
        .notif-gagal { background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; }
        .foto-sekarang { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; display: block; }
    </style>
</head>
<body>

<div class="box-konten">
    <a href="<?php echo $link_kembali; ?>" class="btn-kembali">Kembali ke Dashboard</a>
    <h2>Pengaturan Akun</h2>
    <p>Ubah biodata, password, dan foto profil Anda di sini.</p>
    <hr style="border: 0; height: 1px; background: #e3e6f0; margin-bottom: 20px;">

    <?php if (!empty($pesan_sukses)): ?>
        <div class="notif-sukses"><?php echo $pesan_sukses; ?></div>
    <?php endif; ?>
    <?php if (!empty($pesan_error)): ?>
        <div class="notif-gagal"><?php echo $pesan_error; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <div class="input-group">
            <label>Foto Profil Saat Ini</label>
            <?php if (!empty($siswa['img_profile'])): ?>
                <img src="http://localhost/kas-kelas/frontend/assets/uploads/profiles/<?php echo basename($siswa['img_profile']); ?>" class="foto-sekarang" alt="Profil">
            <?php else: ?>
                <img src="http://localhost/kas-kelas/frontend/assets/logos/person.svg" class="foto-sekarang" alt="Profil">
            <?php endif; ?>
            <input type="file" name="foto_profil">
            <small style="color: #858796;">Format: JPG, PNG, atau SVG</small>
        </div>

        <div class="input-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($siswa['name'] ?? ''); ?>" required>
        </div>

        <div class="input-group">
            <label>Alamat Email</label>
            <input type="email" name="alamat_email" value="<?php echo htmlspecialchars($siswa['email'] ?? ''); ?>" required>
        </div>

        <div class="input-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" placeholder="Kosongkan kalau tidak mau ganti password">
        </div>

        <button type="submit" name="simpan" class="btn-simpan">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
