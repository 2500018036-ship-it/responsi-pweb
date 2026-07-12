<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$motivasi = trim($_POST['motivasi'] ?? '');

$valid = true;

if ($nama === '') {
    $valid = false;
}

if (!preg_match('/^\d{10}$/', $nim)) {
    $valid = false;
}

if ($kelas === '') {
    $valid = false;
}

if (strlen($motivasi) < 20) {
    $valid = false;
}

if (!$valid) {
    header('Location: index.php?status=gagal');
    exit;
}

$filePeserta = 'txt/peserta_workshop.txt';

$tanggal = date('d-m-Y H:i:s');
$barisBaru = "Nama: $nama | NIM: $nim | Kelas: $kelas | Tanggal: $tanggal | Motivasi: $motivasi" . PHP_EOL;

file_put_contents($filePeserta, $barisBaru, FILE_APPEND | LOCK_EX);

header('Location: index.php?status=sukses');
exit;
?>