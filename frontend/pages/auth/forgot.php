<?php session_start()?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles/forgot.css">
</head>

<body>
    <main class="container">
        <section class="login-card">
            <div class="login-content">
                <h1>Forgot Password?</h1>
                <?php if (isset($_SESSION['error_forgot'])): ?>
                    <div class="alert-error">
                        <?php echo $_SESSION['error_forgot'] ?>
                    </div>
                    <?php unset($_SESSION['error_forgot']); ?>
                <?php endif; ?>
                <form action="/kas-kelas/backend/auth/forgot_controller.php" method="post">
                    <div class="input-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="Enter Email">
                    </div>
                    <button type="submit" class="btn-confirm">Confirm</button>
                </form>
                <p class="remember-pass">Ingat password? <a href="sign_in.php">Sign In</a></p>
            </div>
        </section>
    </main>
</body>

</html>