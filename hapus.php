<?php
require 'koneksi.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM akademik.mahasiswa WHERE nim = ?');
        $stmt->execute([$_POST['nim'] ?? '']);
    } catch (PDOException $e) {
        $pesan = $e->getCode() === '23503'
            ? 'Data tidak bisa dihapus karena masih dipakai di tabel KRS.'
            : 'Gagal menghapus: ' . $e->getMessage();
    }
}
header('Location: index.php' . ($pesan ? '?error=' . urlencode($pesan) : ''));
exit;