<?php
/** @var mysqli $connection */

$daftarBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$bulanAwal  = $_GET['awal'] ?? '';
$bulanAkhir = $_GET['akhir'] ?? '';

$userId = $user['id'] ?? $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;

$bulanGrafik = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];

$dataBatang = [];
$nilaiMax = 1;

if ($bulanAwal == '' && $bulanAkhir == '') {
    $totalBayar     = 0;
    $totalTransaksi = 0;

    foreach ($bulanGrafik as $nomorBulan => $namaSingkat) {
        $dataBatang[$nomorBulan] = 0;
    }
} else {
    $kondisiFilter = "WHERE user_id = '$userId' AND category = 'income'";
    if ($bulanAwal != '' && $bulanAkhir != '') {
        $kondisiFilter .= " AND MONTH(date) BETWEEN '$bulanAwal' AND '$bulanAkhir'";
    } elseif ($bulanAwal != '') {
        $kondisiFilter .= " AND MONTH(date) >= '$bulanAwal'";
    } elseif ($bulanAkhir != '') {
        $kondisiFilter .= " AND MONTH(date) <= '$bulanAkhir'";
    }

    $qRingkasan = mysqli_query($connection, "SELECT SUM(nominal) AS total_bayar, COUNT(id) AS total_transaksi FROM kas $kondisiFilter");
    $dataRingkasan = mysqli_fetch_assoc($qRingkasan);

    $totalBayar     = $dataRingkasan['total_bayar'] ?? 0;
    $totalTransaksi = $dataRingkasan['total_transaksi'] ?? 0;

    foreach ($bulanGrafik as $nomorBulan => $namaSingkat) {
        $masukPeriode = true;
        if ($bulanAwal != '' && $nomorBulan < (int)$bulanAwal) {
            $masukPeriode = false;
        }
        if ($bulanAkhir != '' && $nomorBulan > (int)$bulanAkhir) {
            $masukPeriode = false;
        }

        if ($masukPeriode) {
            $queryGrafik = mysqli_query($connection, "SELECT SUM(nominal) AS total FROM kas WHERE user_id = '$userId' AND category = 'income' AND MONTH(date) = '$nomorBulan'");
            $hasilGrafik = mysqli_fetch_assoc($queryGrafik);
            $jumlah = $hasilGrafik['total'] ?? 0;
        } else {
            $jumlah = 0;
        }

        $dataBatang[$nomorBulan] = $jumlah;

        if ($jumlah > $nilaiMax) {
            $nilaiMax = $jumlah;
        }
    }
}
?>
