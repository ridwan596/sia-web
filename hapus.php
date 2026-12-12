<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM akademik.mahasiswa WHERE nim = ?');
        $stmt->execute([$_POST['nim'] ?? '']);
        $_SESSION['sukses'] = 'Data mahasiswa berhasil dihapus.';
    } catch (PDOException $e) {
        $_SESSION['error'] = $e->getCode() === '23503'
            ? 'Data tidak bisa dihapus karena masih dipakai di tabel KRS.'
            : 'Gagal menghapus: ' . $e->getMessage();
    }
}
header('Location: index.php');
exit;