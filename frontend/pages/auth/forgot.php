<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../../styles/forgot.css">
</head>

<body>
    <main class="container">
        <section class="login-card">
            <div class="login-content">
                <h1>Forgot Password?</h1>
                <form action="/kas-kelas/backend/auth/forgot_controller.php" method="post">
                    <div class="input-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="Enter Email">
                    </div>
                    <button type="submit" class="btn-confirm">Confirm</button>
                </form>
            </div>
        </section>
    </main>
</body>

</html>