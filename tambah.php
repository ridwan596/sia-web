<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$n = fn($v) => $v === '' ? null : $v;
$f = [];
foreach (['nim', 'nama', 'angkatan', 'email', 'status', 'no_telepon'] as $k) {
    $f[$k] = trim($_POST[$k] ?? '');
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO akademik.mahasiswa (nim, nama, angkatan, email, status, no_telepon)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $f['nim'], $f['nama'], $n($f['angkatan']),
        $n($f['email']), $n($f['status']), $n($f['no_telepon']),
    ]);
    $_SESSION['sukses'] = 'Data mahasiswa berhasil ditambahkan.';
} catch (PDOException $e) {
    $_SESSION['flash_form'] = [
        'mode'  => 'tambah',
        'data'  => $f,
        'error' => $e->getCode() === '23505' ? 'NIM sudah terdaftar.' : 'Gagal menyimpan: ' . $e->getMessage(),
    ];
}

header('Location: index.php');
exit;