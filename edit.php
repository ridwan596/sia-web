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
            'UPDATE akademik.mahasiswa
             SET nama = ?, angkatan = ?, email = ?, status = ?, no_telepon = ?
             WHERE nim = ?'
        );
        $stmt->execute([
            $f['nama'], $f['angkatan'], $n($f['email']),
            $n($f['status']), $n($f['no_telepon']), $f['nim'],
        ]);
        if ($stmt->rowCount() === 0) {
            $galat = 'Data tidak ditemukan.';
        } else {
            $_SESSION['sukses'] = 'Data mahasiswa berhasil diperbarui.';
        }
    } catch (PDOException $e) {
        $galat = pesanDb($e);
    }
}

if ($galat !== '') {
    $_SESSION['flash_form'] = ['mode' => 'edit', 'data' => $f, 'error' => $galat];
}

header('Location: index.php');
exit;