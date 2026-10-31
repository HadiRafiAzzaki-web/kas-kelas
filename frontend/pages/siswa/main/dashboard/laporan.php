<?php
include 'koneksi.php';

// Ambil info profil anggota
$ambil_user = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = 1");
$user = mysqli_fetch_assoc($ambil_user);

// Hitung total bayar (SUM) dan jumlah baris transaksi kas (COUNT) secara live sesuai Gambar 3
$hitung_total = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total_bayar, COUNT(id_kas) AS total_transaksi FROM kas WHERE id_anggota = 1");
$laporan = mysqli_fetch_assoc($hitung_total);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kas Kelas - Laporan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="wadah-utama">
    <div class="judul-aplikasi">LAPORAN</div>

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
                <a href="riwayat.php">Riwayat</a>
                <a href="laporan.php" class="aktif">Laporan</a>
            </div>
            <div class="ikon-kanan">
                <div class="lingkaran-ikon">⚙</div>
                <div class="lingkaran-ikon">🔔</div>
                <div class="foto-mini"></div>
            </div>
        </div>

        <div class="filter-laporan">
            <span>PERIODE :</span>
            <select><option>Pilih Bulan</option></select>
            <span>S/D</span>
            <select><option>Pilih Bulan</option></select>
        </div>

        <div class="baris-kartu">
            <div class="kartu">
                <span class="label-kartu">Total pembayaran</span>
                <span class="nilai-kartu">Rp <?= number_format($laporan['total_bayar'], 0, ',', '.'); ?></span>
            </div>
            <div class="kartu">
                <span class="label-kartu">Total transaksi</span>
                <span class="nilai-kartu"><?= $laporan['total_transaksi']; ?> Transaksi</span>
            </div>
            <div class="kartu">
                <span class="label-kartu">Belum bayar</span>
                <span class="nilai-kartu">Tidak ada</span>
            </div>
        </div>

        <!-- Render area grafik batang/garis imitasi CSS -->
        <div class="area-grafik">
            <div class="label-y" style="top:20px;">Rp 20k</div>
            <div class="label-y" style="top:90px;">Rp 10k</div>
            
            <div class="dummy-grafik-line">
                <div class="dummy-garis-tren"></div>
            </div>
            
            <div class="labels-x">
                <span>Jan</span>
                <span>Feb</span>
                <span>Mar</span>
                <span>Mei</span>
                <span>Jun</span>
                <span>Jul</span>
                <span>Aug</span>
            </div>
        </div>
    </div>
</div>

</body>
</html>
