<?php
require __DIR__ . '/../../../../../backend/auth.php';
include __DIR__ . '/../../../../../backend/connection.php';
include __DIR__ . '/../../../utils/numberFormat.php';
include __DIR__ . '/../../../../../backend/auth/getUserData.php';
include __DIR__ . '/../../../../../backend/queries/bendahara/edit_detail_query.php';

if ($data['role'] !== 'bendahara') {
    header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title . ' #' . $id ?></title>
    <link rel="stylesheet" href="../../styles/header.css">
    <link rel="stylesheet" href="../../styles/logout_modal.css">
    <link rel="stylesheet" href="../../styles/sidebar.css">
    <link rel="stylesheet" href="../../styles/edit_detail.css">
</head>

<body>
    <main class="container">
        <?php include __DIR__ . '/../../../components/sidebar.php' ?>
        <section class="dashboard">
            <?php include __DIR__ . '/../../../components/header.php' ?>
            <?php if ($error): ?>
                <p class="form-error" role="alert"><?php echo $error ?></p>
            <?php endif; ?>
            <form class="edit-form" action="/kas-kelas/backend/controllers/bendahara/edit_detail_controller.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id ?>">

                <label for="name">Nama</label>
                <input type="text" id="name" value="<?php echo $transaction['user_name'] ?? '' ?>" disabled>

                <label for="date">Tanggal</label>
                <input type="date" id="date" name="date" value="<?php echo $transaction['date'] ?>" required>

                <label for="nominal">Nominal</label>
                <input type="number" id="nominal" name="nominal" value="<?php echo $transaction['nominal'] ?>" required>

                <label for="description">Deskripsi</label>
                <input type="text" id="description" name="description" value="<?php echo $transaction['description'] ?? '' ?>">
                <div class="form-actions">
                    <a href="<?php echo $cancel ?>" class="btn">Cancel</a>
                    <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>
        <?php include __DIR__ . '/../../../components/modalLogout.php' ?>
    </main>
    <script src="../../scripts/logout_modal.js"></script>
</body>

</html>