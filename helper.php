<?php
function bersihkanForm(array $src): array
{
    $f = [];
    foreach (['nim', 'nama', 'angkatan', 'email', 'status', 'no_telepon'] as $k) {
        $f[$k] = trim($src[$k] ?? '');
    }
    return $f;
}

function validasiMahasiswa(array $f): string
{
    if ($f['nim'] === '') {
        return 'NIM wajib diisi.';
    }
    if (!preg_match('/^[0-9]{5,20}$/', $f['nim'])) {
        return 'NIM harus berupa angka (5 sampai 20 digit).';
    }
    if ($f['nama'] === '') {
        return 'Nama wajib diisi.';
    }
    if (mb_strlen($f['nama']) > 100) {
        return 'Nama maksimal 100 karakter.';
    }
    if ($f['angkatan'] === '') {
        return 'Angkatan wajib diisi.';
    }
    if (!preg_match('/^[0-9]{4}$/', $f['angkatan'])) {
        return 'Angkatan harus 4 digit angka, contoh: 2024.';
    }
    if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) {
        return 'Format email tidak valid.';
    }
    if ($f['no_telepon'] !== '' && !preg_match('/^[0-9+]{8,15}$/', $f['no_telepon'])) {
        return 'No. telepon harus berupa angka (8 sampai 15 digit).';
    }
    return '';
}

function pesanDb(PDOException $e): string
{
    error_log('DB error: ' . $e->getMessage());
    switch ($e->getCode()) {
        case '23505':
            return 'NIM sudah terdaftar.';
        case '23502':
            if (preg_match('/column "([^"]+)"/', $e->getMessage(), $m)) {
                return 'Kolom ' . $m[1] . ' wajib diisi.';
            }
            return 'Ada kolom wajib yang belum diisi.';
        case '23514':
            return 'Isian tidak memenuhi aturan database.';
        case '22001':
            return 'Ada isian yang terlalu panjang.';
        case '22P02':
            return 'Format salah pada salah satu isian.';
        default:
            return 'Gagal menyimpan data. Silakan coba lagi.';
    }
}