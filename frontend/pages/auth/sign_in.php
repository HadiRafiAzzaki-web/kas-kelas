<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="../../styles/sign_in.css">
</head>

<body>
    <main class="container">
        <div class="login-sidebar">
            <div class="sidebar-content">
                <h1>KasKelas</h1>
                <p>Silahkan masuk untuk mengakses akun Anda dan mulai mengelola keuangan kelas Anda.</p>
            </div>
        </div>

        <div class="login-main">
            <div class="login-card">
                <h2>Sign In</h2>
                <p class="subtitle">Masuk kembali ke akun KasKelas Anda</p>
                <form action="../../../backend/auth/sign_in_controller.php" method="post">
                    <div class="input-group">
                        <label for="username">Username:</label>
                        <input type="text" name="username" placeholder="Enter username" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="Enter email" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" placeholder="Enter password" required>
                    </div>
                    <div class="form-options">
                        <label><input type="checkbox">Ingat Saya</label>
                        <a href="#" class="forgot-pass">Lupa Sandi?</a>
                    </div>
                    <button type="submit" class="btn-login">Masuk</button>
                </form>
                <p class="sign-up-text">Belum punya akun? <a href="../auth/sign_up.php">Sign Up</a></p>
            </div>
        </div>
    </main>
</body>

</html>