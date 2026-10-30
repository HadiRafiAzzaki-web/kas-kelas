<?php
$features = [
    [
        "image" => "../assets/logos/security.svg",
        "alt" => "Keamanan",
        "title" => "Aman & Terpercaya",
        "description" => "Data tersimpan dengan aman dan hanya dapat diakses oleh bendahara.",
    ],

    [
        "image" => "../assets/logos/catatan.svg",
        "alt" => "Catatan",
        "title" => "Pencatatan Mudah",
        "description" => "Catat pemasukan dan pengeluaran kas kelas dengan cepat dan praktis.",
    ],

    [
        "image" => "../assets/logos/multi-user.svg",
        "alt" => "Multi User",
        "title" => "Akses Multi-User",
        "description" => "Bendahara dan siswa dapat mengakses sesuai peran masing-masing."
    ],

    [
        "image" => "../assets/logos/report.svg",
        "alt" => "Laporan",
        "title" => "Laporan Lengkap",
        "description" => "Lihat riwayat transaksi dan laporan keuangan kapan saja.",
    ]
];

$faqs = [
    [
        "no" => 1,
        "question" => "Apakah bayar kasnya bisa langsung lewat web ini?",
        "answer" => "Tidak. Pembayaran tetap dilakukan secara manual. Web ini digunakan khusus untuk pencatatan, konfirmasi, dan transparansi laporan saldo"
    ],

    [
        "no" => 2,
        "question" => "Berapa lama waktu yang dibutuhkan sampai status pembayaran saya berubah jadi Lunas?",
        "answer" => "Karena verifikasinya manual, statusmu akan berubah setelah bendahara membuka web dan memeriksa uangnya (biasanya maksimal 1x24 jam atau saat jam istirahat sekolah)."
    ],

    [
        "no" => 3,
        "question" => "Bisakah saya menghapus atau mengedit riwayat riwayat transaksi?",
        "answer" => "Anggota kelas hanya memiliki akses melihat. Jika ada kesalahan pencatatan saldo atau status, segera laporkan ke bendahara kelas agar segera diperbaiki ."
    ],

    [
        "no" => 4,
        "question" => "Kalau saya lupa bayar kas berminggu-minggu, apa yang terjadi?",
        "answer" => "Sistem akan menghitung akumulasi tunggakanmu dan menampilkan status ada tanggungan di halaman profil."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>

<body>
    <header>
        <h1>KasKelas</h1>
        <nav>
            <a href="#home">Beranda</a>
            <a href="#features">Fitur</a>
            <a href="#faq">FAQ</a>
        </nav>
        <div class="auth">
            <a href="auth/sign_in.php" class="sign-in">Masuk</a>
            <a href="auth/sign_up.php" class="sign-up">Buat Akun</a>
        </div>
    </header>

    <main class="container">
        <section class="hero" id="home">
            <div class="hero-text">
                <h2>Kelola Keuangan Kelas dengan Mudah dan Aman</h2>
                <p class="hero-text-p">Kas kelas hadir untuk membantu pengelolaan uang kas kelas secara lebih tertib, transparan, dan mudah diakses oleh seluruh anggota kelas.</p>
                <a href="auth/sign_in.php" class="cta-button">Mulai Sekarang</a>
            </div>
            <div class="hero-img">
                <img src="../assets/images/hero-img.png" alt="Hero Image">
            </div>
        </section>
        <section id="features" class="features-container">
            <div class="features-decoration">
                <p>Fitur Unggulan</p>
            </div>
            <h2>Kenapa Memilih Kas Kelas?</h2>
            <p>
                Kami menyediakan solusi pengelolaan
            </p>
            <div class="features-list">
                <?php foreach ($features as $feature): ?>
                    <div class="feature card">
                        <div class="feature-img-background">
                            <img src=<?php echo $feature['image']; ?> alt=<?php echo $feature['alt']; ?>>
                        </div>
                        <div class="feature-text">
                            <h3><?php echo $feature['title']; ?></h3>
                            <p><?php echo $feature['description']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            </div>
        </section>
        <section id="faq" class="faq-container">
            <h2>Frequently Asked Question</h2>
            <?php foreach ($faqs as $faq): ?>
                <div class="faq-list">
                    <button class="faq-question">
                        <span><?php echo $faq['no'] . '. ' . $faq['question']; ?></span>
                        <span class="arrow">></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            <p><?php echo $faq['answer']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
        <footer>
            © 2026 KasKelas. All rights reserved.
        </footer>
    </main>
    <script src="../scripts/index.js"></script>
</body>

</html>