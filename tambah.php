<?php
session_start();
require 'koneksi.php';
require 'helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$n = fn($v) => $v === '' ? null : $v;
$f = bersihkanForm($_POST);
$galat = validasiMahasiswa($f);

if ($galat === '') {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO akademik.mahasiswa (nim, nama, angkatan, email, status, no_telepon)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $f['nim'], $f['nama'], $f['angkatan'],
            $n($f['email']), $n($f['status']), $n($f['no_telepon']),
        ]);
        $_SESSION['sukses'] = 'Data mahasiswa berhasil ditambahkan.';
    } catch (PDOException $e) {
        $galat = pesanDb($e);
    }
}

if ($galat !== '') {
    $_SESSION['flash_form'] = ['mode' => 'tambah', 'data' => $f, 'error' => $galat];
}

header('Location: index.php');
exit;