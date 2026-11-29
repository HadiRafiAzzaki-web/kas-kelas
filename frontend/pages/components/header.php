<?php
/**
 * @var array{
 *     role: string,
 *     img_profile: ?string,
 * } $data
 */
$halamanAktif = basename($_SERVER['PHP_SELF']);
?>

<header>
    <?php if ($data['role'] === 'bendahara'): ?>
    <nav>
        <a href="dashboard.php" class="<?= $halamanAktif === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
        <a href="students.php" class="<?= $halamanAktif === 'students.php' ? 'active' : '' ?>">Siswa</a>
        <a href="income.php" class="<?= $halamanAktif === 'income.php' ? 'active' : '' ?>">Pemasukan</a>
        <a href="expenditure.php" class="<?= $halamanAktif === 'expenditure.php' ? 'active' : '' ?>">Pengeluaran</a>
        <a href="confirm_payment.php" class="<?= $halamanAktif === 'confirm_payment.php' ? 'active' : '' ?>">Konfirmasi Pembayaran</a>
        <a href="report.php" class="<?= $halamanAktif === 'report.php' ? 'active' : '' ?>">Laporan</a>
    </nav>
    <?php else : ?>
    <nav>
        <a href="index.php" class="<?= $halamanAktif === 'index.php' ? 'active' : '' ?>">Dashboard</a>
        <a href="kas_saya.php" class="<?= $halamanAktif === 'kas_saya.php' ? 'active' : '' ?>">Kas Saya</a>
        <a href="bayar_kas.php" class="<?= $halamanAktif === 'bayar_kas.php' ? 'active' : '' ?>">Bayar Kas</a>
        <a href="riwayat.php" class="<?= $halamanAktif === 'riwayat.php' ? 'active' : '' ?>">Riwayat</a>
        <a href="laporan.php" class="<?= $halamanAktif === 'laporan.php' ? 'active' : '' ?>">Laporan</a>
    </nav>
    <?php endif; ?>
    <div class="header-submenu">
        <div class="setting">
            <a href="http://localhost/kas-kelas/frontend/pages/components/settings.php">
                <img src="http://localhost/kas-kelas/frontend/assets/logos/setting.svg" alt="Setting">
            </a>
        </div>
        <div class="header-profile">
            <?php if ($data['img_profile'] !== null && $data['img_profile'] !== '') { ?>
                <img src="http://localhost/kas-kelas/frontend/assets/uploads/profiles/<?php echo basename($data['img_profile']); ?>" alt="Profile" onclick="return confirm('Profile');">
            <?php } else { ?>
                <img src="http://localhost/kas-kelas/frontend/assets/logos/person.svg" alt="Profile" onclick="return confirm('Profile');">
            <?php } ?>
        </div>
    </div>
</header>
