<?php
include 'koneksi.php';

// Ambil info profil anggota
$ambil_user = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = 1");
$user = mysqli_fetch_assoc($ambil_user);

// Ambil data bulanan (Rp 20.000) sesuai Gambar 2
$ambil_riwayat = mysqli_query($koneksi, "SELECT * FROM kas WHERE id_anggota = 1 AND jumlah = 20000 ORDER BY id_kas ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kas Kelas - Riwayat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="wadah-utama">
    <div class="judul-aplikasi">RIWAYAT</div>

    <div class="sidebar">
        <div class="foto-profil"></div>
        <div class="info-box"><?= $user['nama']; ?></div>
        <div class="info-box">👤 <?= $user['peran']; ?></div>
        
        <div class="status-tanggungan" style="color:#00cc44; background-color:#e8f5e9;">✓ Tidak ada tanggungan</div>
        <a href="riwayat.php" style="background-color:#4caf50; color:white; margin-bottom:8px; text-decoration:none; width:100%; padding:10px; border-radius:20px; font-weight:bold; font-size:13px; text-align:center;">+ BAYAR KAS</a>
        <a href="#" class="tombol-logout">[→ LOGOUT</a>
    </div>

    <div class="konten-kanan">
        <div class="menu-atas">
            <div class="navigasi">
                <a href="kas_saya.php">Kas saya</a>
                <a href="riwayat.php" class="aktif">Riwayat</a>
                <a href="laporan.php">Laporan</a>
            </div>
            <div class="ikon-kanan">
                <div class="lingkaran-ikon">⚙</div>
                <div class="lingkaran-ikon">🔔</div>
                <div class="foto-mini"></div>
            </div>
        </div>

        <div class="filter-box">
            <select>
                <option>Bulan</option>
            </select>
        </div>

        <div class="area-tabel">
            <div class="header-tabel-custom">
                <span>TANGGAL</span>
                <span>KETERANGAN</span>
                <span>JENIS</span>
                <span>JUMLAH</span>
                <span>STATUS</span>
            </div>
            <div class="isi-tabel-scroll">
                <?php while($data = mysqli_fetch_assoc($ambil_riwayat)) { ?>
                <div class="baris-data">
                    <span><?= date('d/m/Y', strtotime($data['tanggal'])); ?></span>
                    <span><?= $data['keterangan']; ?></span>
                    <span><?= $data['jenis']; ?></span>
                    <span>Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?></span>
                    <span><?= $data['status']; ?></span>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
