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
        'UPDATE akademik.mahasiswa
         SET nama = ?, angkatan = ?, email = ?, status = ?, no_telepon = ?
         WHERE nim = ?'
    );
    $stmt->execute([
        $f['nama'], $n($f['angkatan']), $n($f['email']),
        $n($f['status']), $n($f['no_telepon']), $f['nim'],
    ]);
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = 'Data tidak ditemukan.';
    } else {
        $_SESSION['sukses'] = 'Data mahasiswa berhasil diperbarui.';
    }
} catch (PDOException $e) {
    $_SESSION['flash_form'] = [
        'mode'  => 'edit',
        'data'  => $f,
        'error' => 'Gagal mengubah data: ' . $e->getMessage(),
    ];
}

header('Location: index.php');
exit;