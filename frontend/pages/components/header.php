<?php
/**
 * @var array{
 *     role: string,
 *     img_profile: ?string,
 * } $data
 */
?>

<header>
    <?php if ($data['role'] === 'bendahara'): ?>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php">Siswa</a>
        <a href="income.php">Pemasukan</a>
        <a href="expenditure.php">Pengeluaran</a>
        <a href="report.php">Laporan</a>
    </nav>
    <?php else : ?>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="kas_saya.php">Kas Saya</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="laporan.php">Laporan</a>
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
