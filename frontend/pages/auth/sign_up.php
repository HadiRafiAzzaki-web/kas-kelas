<?php
$classes = [
    // "X DPIB", "XI DPIB", "XII DPIB",
    "X RPL 1", "X RPL 2", "XI RPL 1", "XI RPL 2", "XII RPL 1", "XII RPL 2",
    // "X TKJ 1", "X TKJ 2", "X TKJ 3", "X TKJ 4", "XI TKJ 1", "XI TKJ 2", "XI TKJ 3", "XI TKJ 4", "XII TKJ 1", "XII TKJ 2", "XII TKJ 3", "XII TKJ 4",
    // "X TKR 1", "X TKR 2", "X TKR 3", "X TKR 4", "XI TKR 1", "XI TKR 2", "XI TKR 3", "XI TKR 4", "XII TKR 1", "XII TKR 2", "XII TKR 3", "XI TKR 4",
    // "X TSM 1", "X TSM 2", "XI TSM 1", "XI TSM 2", "XII TSM 1", "XII TSM 2",
    // "X DKV 1", "X DKV 2", "X DKV 3", "XI DKV 1", "XI DKV 2", "XI DKV 3",
    // "X ANM 1", "X ANM 2", "XI ANM 1", "XI ANM 2", "XII ANM 1", "XII ANM 2",
    // "X SIJA", "XI SIJA", "XII SIJA", "XIII SIJA",
    // "X LPKC 1", "X LPKC 2", "X LPKC 3", "LPKC 4", "XI LPKC 1", "XI LPKC 2", "XI LPKC 3", "XI LPKC 4", "XII LPKC 1", "XII LPKC 2", "XII LPKC 3", "XI LPKC 4",
];
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="styles/sign_in.css">
</head>

<body>
    <main class="container">
        <div class="login-sidebar">
            <div class="sidebar-content">
                <h1>KasKelas</h1>
                <p>Silahkan buat akun KasKelas Anda untuk mulai mengelola keuangan kelas Anda</p>
            </div>
        </div>

        <div class="login-main">
            <div class="login-card">
                <h2>Sign Up</h2>
                <p class="subtitle">Buat akun KasKelas Anda</p>
                <?php if (isset($_SESSION['error_signup'])): ?>
                    <div class="alert-error">
                        <?php echo $_SESSION['error_signup'] ?>
                    </div>
                    <?php unset($_SESSION['error_signup']); ?>
                <?php endif; ?>
                <form action="/kas-kelas/backend/auth/sign_up_controller.php" method="post">
                    <div class="input-group">
                        <label for="name">Nama:</label>
                        <input type="text" name="name" placeholder="Enter Nama" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="Enter Email" required>
                    </div>
                    <div class="input-group">
                        <label for="class_name">Kelas:</label>
                        <input type="text" id="class_name" name="class_name" list="class-list" autocomplete="off" placeholder="Cari Kelas" required>
                        <datalist id="class-list">
                            <?php foreach ($classes as $class): ?>
                                <option value="<?php echo $class ?>"><?php echo $class ?></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="input-group">
                        <label for="address">Alamat:</label>
                        <input type="text" name="address" placeholder="Enter Alamat">
                    </div>
                    <div class="input-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" placeholder="Enter Password" required>
                    </div>
                    <button type="submit" class="btn-login">Buat Akun</button>
                </form>
                <p class="sign-up-text">Sudah punya akun? <a href="../auth/sign_in.php">Sign In</a></p>
            </div>
        </div>
    </main>
</body>

</html>