<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';
$reason = trim($_POST['reason'] ?? '');

if (!$id || !in_array($action, ['approved', 'rejected'], true)) {
    exit('Invalid');
}

$class = $data['class_name'];

$pageBase = '/kas-kelas/frontend/pages/bendahara/main/dashboard/';
$reviewPage = $pageBase . 'review_payment.php?id=' . urlencode($id);
$listPage = $pageBase . 'confirm_payment.php';

if ($action === 'reject' && $reason === '') {
    header("Location: $reviewPage");
    exit();
}

try {
    $stmt = mysqli_prepare($connection, "select p.* from payments p join users u on u.id = p.user_id where p.id = ? and u.class_name = ? for update");
    mysqli_stmt_bind_param($stmt, "is", $id, $class);
    mysqli_stmt_execute($stmt);
    $payment = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$payment) {
        mysqli_rollback($connection);
        exit('Pemabayaran tidak ditemukan');
    }

    if ($payment['status'] !== 'pending') {
        mysqli_rollback($connection);
        header("Location: $reviewPage");
        exit();
    }

    if ($action === 'approved') {
        $description = $payment['description'] !== null && $payment['description'] !== '' ? $payment['description'] : 'Pembayaran kas (' . $payment['method'] . ')';

        $insert = mysqli_prepare($connection, "insert into kas (user_id, id_bendahara, date, nominal, category, description) values (?, ?, ?, ?, 'income', ?)");
        mysqli_stmt_bind_param($insert, "iisis", $payment['user_id'], $idUser, $payment['paid_at'], $payment['nominal'], $description);
        mysqli_stmt_execute($insert);
        $kasId = mysqli_insert_id($connection);

        $update = mysqli_prepare($connection, "update payments set status = 'approved', kas_id = ?, reviewed_by = ?, reviewed_at = now() where id = ? and status = 'pending'");
        mysqli_stmt_bind_param($update, "iii", $kasId, $idUser, $id);
        mysqli_stmt_execute($update);

        mysqli_commit($connection);
        header("Location: $listPage");
        exit();
    }

    $update = mysqli_prepare($connection, "update payments set status = 'rejected', reject_reason = ?, reviewed_by = ?, reviewed_at = now() where id = ? and status = 'pending'");
    mysqli_stmt_bind_param($update, "sii", $reason, $idUser, $id);
    mysqli_stmt_execute($update);

    mysqli_commit($connection);
    header("Location: $listPage");
    exit();
} catch (Throwable $e) {
    mysqli_commit($connection);
    header("Location: $reviewPage");
    exit();
}