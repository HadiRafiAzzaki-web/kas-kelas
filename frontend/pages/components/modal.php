<?php

/**
 * @var string  $transactionType
 */

include __DIR__ . '/../../../backend/connection.php';
include __DIR__ . '/../../../backend/auth/getUserData.php';
require __DIR__ . '/../../../backend/auth.php';

$isIncome = ($transactionType === 'income');
$students = [];
$class = $data['class_name'];
date_default_timezone_set("Asia/Jakarta");

if ($isIncome) {
    $queryStudents = mysqli_query($connection, "select id, name from users where role = 'siswa' and class_name = '$class'");
    if ($queryStudents) {
        while ($student = mysqli_fetch_assoc($queryStudents)) {
            $students[] = $student;
        }
    }
}
?>

<div class="modal-container" id="modal-container">
    <div class="modal">
        <div class="modal-header">
            <h2><?php $isIncome ? 'Tambah Pemasukan' : 'Tambah Pengeluaran'; ?></h2>
            <p><?php $isIncome ? 'Catat Pembayaran Siswa' : 'Catat Pengeluaran Kas Kelas'; ?></p>
        </div>
        <form action="/kas-kelas/backend/controllers/bendahara/add_controller.php" method="post">
            <input type="hidden" name="category" value="<?php echo $isIncome ? 'income' : 'expend'; ?>">
            <table class="input-form">
                <?php if ($isIncome): ?>
                    <tr>
                        <td><label for="user_id">Nama Siswa</label></td>
                        <td>
                            <select name="user_id" id="user_id">
                                <option value="">Pilih Siswa</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo (int) $student['id']; ?>"><?php echo $student['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td><label for="nominal">Nominal</label></td>
                    <td><input type="number" name="nominal" id="nominal" min="1" placeholder="Masukkan Nominal" required></td>
                </tr>
                <tr>
                    <td><label for="date">Tanggal</label></td>
                    <td><input type="date" name="date" id="date" value="<?php echo date('Y-m-d'); ?>" required></td>
                </tr>
                <tr>
                    <td><label for="description">Keterangan</label></td>
                    <td><textarea type="text" name="description" id="description" rows="3" placeholder="Masukkan Keterangan" required></textarea></td>
                </tr>
            </table>
            <div class="modal-actions">
                <button type="button" class="close-modal" id="closeModal">Batal</button>
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>