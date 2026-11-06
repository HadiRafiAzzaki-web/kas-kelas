<?php
// 1. Hubungkan file koneksi ke database kas_kelas_db
include 'koneksi.php';

// 2. Ambil data identitas anggota (Davi Maulana)
$ambil_user = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = 1");
$user = mysqli_fetch_assoc($ambil_user);

// 3. Ambil data Kas Mingguan (Rp 5.000) untuk Halaman Kas Saya
$ambil_kas_saya = mysqli_query($koneksi, "SELECT * FROM kas WHERE id_anggota = 1 AND jumlah = 5000 ORDER BY id_kas DESC");

// 4. Ambil data Kas Bulanan (Rp 20.000) untuk Halaman Riwayat
$ambil_riwayat = mysqli_query($koneksi, "SELECT * FROM kas WHERE id_anggota = 1 AND jumlah = 20000 ORDER BY id_kas ASC");

// 5. Hitung Akumulasi Total Pembayaran & Transaksi untuk Laporan secara Live
$hitung_laporan = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total_bayar, COUNT(id_kas) AS total_transaksi FROM kas WHERE id_anggota = 1");
$laporan = mysqli_fetch_assoc($hitung_laporan);

// Menentukan tab mana yang sedang aktif saat diklik (Bawaan awal: kas_saya)
$tab_aktif = isset($_GET['halaman']) ? $_GET['halaman'] : 'kas_saya';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kas Kelas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wadah-utama">

    <!-- ==================== SIDEBAR SEBELAH KIRI ==================== -->
    <div class="sidebar">
        <div class="judul-aplikasi">KAS KELAS</div>
        <div class="foto-profil"></div>
        <div class="info-box"><?= htmlspecialchars($user['nama']); ?></div>
        <div class="info-box">👤 <?= htmlspecialchars($user['peran']); ?></div>
        
        <div class="status-tanggungan">✓ Tidak ada tanggungan</div>
        </div>
       <a href="logout.php" class="tombol-logout">[➔ LOGOUT</a>
    </div>

    <!-- ==================== AREA ISI SEBELAH KANAN ==================== -->
    <div class="konten-kanan">
        
        <!-- Bar Menu Navigasi Atas -->
        <div class="menu-atas">
            <div class="navigasi">
                <a href="index.php?halaman=kas_saya" class="<?= $tab_aktif == 'kas_saya' ? 'aktif' : ''; ?>">Kas saya</a>
                <a href="index.php?halaman=riwayat" class="<?= $tab_aktif == 'riwayat' ? 'aktif' : ''; ?>">Riwayat</a>
                <a href="index.php?halaman=laporan" class="<?= $tab_aktif == 'laporan' ? 'aktif' : ''; ?>">Laporan</a>
            </div>
            <div class="ikon-kanan">
                <div class="lingkaran-ikon">⚙</div>
                <div class="lingkaran-ikon">🔔</div>
                <div class="foto-mini"></div>
            </div>
        </div>

        <!-- ==================== SLIDE KONTEN 1: KAS SAYA ==================== -->
        <div class="slide-konten <?= $tab_aktif == 'kas_saya' ? 'aktif' : ''; ?>">
            <div class="baris-kartu">
                <div class="kartu">
                    <span class="label-kartu">Kas Setiap Seminggu</span>
                    <span class="nilai-kartu">Rp 5.000</span>
                </div>
                <div class="kartu">
                    <span class="label-kartu">Total Bayar Kas Perbulan</span>
                    <span class="nilai-kartu">Rp 20.000</span>
                </div>
                <div class="kartu">
                    <span class="label-kartu">Status</span>
                    <span class="nilai-kartu lunas">✓ LUNAS</span>
                </div>
            </div>

            <div class="area-tabel">
                <div class="header-tabel-custom">
                    <span>PERIODE</span>
                    <span>JUMLAH</span>
                    <span>STATUS</span>
                </div>
                <div class="isi-tabel-scroll">
                    <?php while($data = mysqli_fetch_assoc($ambil_kas_saya)) { ?>
                    <div class="baris-data">
                        <span><?= date('d/m/Y', strtotime($data['tanggal'])); ?></span>
                        <span>Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?></span>
                        <span><?= htmlspecialchars($data['status']); ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- ==================== SLIDE KONTEN 2: RIWAYAT ==================== -->
        <div class="slide-konten <?= $tab_aktif == 'riwayat' ? 'aktif' : ''; ?>">
            <div class="filter-box">
                <select>
                    <option value="">Pilih Bulan</option>
                    <option value="JANUARI">Januari</option>
                    <option value="FEBRUARI">Februari</option>
                    <option value="MARET">Maret</option>
                    <option value="APRIL">April</option>
                    <option value="MEI">Mei</option>
                    <option value="JUNI">Juni</option>
                    <option value="JULI">Juli</option>
                    <option value="AGUSTUS">Agustus</option>
                    <option value="SEPTEMBER">September</option>
                    <option value="OKTOBER">Oktober</option>
                    <option value="NOVEMBER">November</option>
                    <option value="DESEMBER">Desember</option>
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
                        <span><?= htmlspecialchars($data['keterangan']); ?></span>
                        <span><?= htmlspecialchars($data['jenis']); ?></span>
                        <span>Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?></span>
                        <span><?= htmlspecialchars($data['status']); ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- ==================== SLIDE KONTEN 3: LAPORAN ==================== -->
        <div class="slide-konten <?= $tab_aktif == 'laporan' ? 'aktif' : ''; ?>">
            
            <!-- 🟢 PILIHAN BULAN (SELECT OPTION) PERIODE LAPORAN -->
            <div class="filter-laporan">
                <span>PERIODE :</span>
                <select name="bulan_awal">
                    <option value="JANUARI">Januari</option>
                    <option value="FEBRUARI">Februari</option>
                    <option value="MARET">Maret</option>
                    <option value="APRIL">April</option>
                    <option value="MEI">Mei</option>
                    <option value="JUNI">Juni</option>
                    <option value="JULI" selected>Juli</option>
                    <option value="AGUSTUS">Agustus</option>
                    <option value="SEPTEMBER">September</option>
                    <option value="OKTOBER">Oktober</option>
                    <option value="NOVEMBER">November</option>
                    <option value="DESEMBER">Desember</option>
                </select>
                
                <span>S/D</span>
                
                <select name="bulan_akhir">
                    <option value="JANUARI">Januari</option>
                    <option value="FEBRUARI">Februari</option>
                    <option value="MARET">Maret</option>
                    <option value="APRIL">April</option>
                    <option value="MEI">Mei</option>
                    <option value="JUNI">Juni</option>
                    <option value="JULI" selected>Juli</option>
                    <option value="AGUSTUS">Agustus</option>
                    <option value="SEPTEMBER">September</option>
                    <option value="OKTOBER">Oktober</option>
                    <option value="NOVEMBER">November</option>
                    <option value="DESEMBER">Desember</option>
                </select>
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
                    <span class="nilai-kartu" style="color: #d32f2f;">Tidak ada</span>
                </div>
            </div>

            <div class="area-grafik">
                <div class="label-y" style="top:25px;">Rp 20k</div>
                <div class="label-y" style="top:95px;">Rp 10k</div>
                
                <div class="dummy-grafik-line">
                    <div class="dummy-garis-tren"></div>
                    <div class="titik-grafik" style="bottom: 20%; left: 5%;"></div>
                    <div class="titik-grafik" style="bottom: 45%; left: 35%;"></div>
                    <div class="titik-grafik" style="bottom: 70%; left: 70%;"></div>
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
</div>

</body>
</html>
