<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="../../styles/forgot.css">
</head>
<body>
    <main class="container">
        <section class="login-card">
            <div class="login-content">
                <h1>Reset Password?</h1>
                <form action="/kas-kelas/backend/auth/reset_controller.php" method="post">
                    <?php $email = $_GET['email'] ?? ''; ?>
                    <input type="hidden" name="email" value="<?php echo $_GET['email'] ?>">
                    <div class="input-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" placeholder="Enter Password" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Confirm Password:</label>
                        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" class="btn-confirm">Confirm</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>