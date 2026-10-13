<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../../styles/sign_in.css">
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
                <form action="">
                    <div class="input-group">
                        <label for="username">Username:</label>
                        <input type="text" name="username" placeholder="Enter username" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="Enter email" required>
                    </div>
                    <div class="input-group">
                        <label for="noPhone">Phone Number:</label>
                        <input type="number" name="noPhone" placeholder="Enter phone number" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" placeholder="Enter password" required>
                    </div>
                    <button type="submit" class="btn-login">Masuk</button>
                </form>
                <p class="sign-up-text">Sudah punya akun? <a href="../auth/sign_in.php">Sign In</a></p>
            </div>
        </div>
    </main>
</body>
</html>