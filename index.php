<?php
session_start();
require 'koneksi.php';

$q = trim($_GET['q'] ?? '');
$kolom = 'nim, nama, angkatan, email, status, no_telepon';

if ($q !== '') {
    $stmt = $pdo->prepare(
        "SELECT $kolom FROM akademik.mahasiswa
         WHERE nim::text ILIKE :q1 OR nama::text ILIKE :q2 OR email::text ILIKE :q3
         ORDER BY nim"
    );
    $like = '%' . $q . '%';
    $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
    $data = $stmt->fetchAll();
} else {
    $data = $pdo->query("SELECT $kolom FROM akademik.mahasiswa ORDER BY nim")->fetchAll();
}

$total = (int) $pdo->query('SELECT COUNT(*) FROM akademik.mahasiswa')->fetchColumn();
$aktif = (int) $pdo->query("SELECT COUNT(*) FROM akademik.mahasiswa WHERE LOWER(status) = 'aktif'")->fetchColumn();

// pesan sekali tampil (flash)
$sukses = $_SESSION['sukses'] ?? '';
$galat  = $_SESSION['error'] ?? '';
$flash  = $_SESSION['flash_form'] ?? null;
unset($_SESSION['sukses'], $_SESSION['error'], $_SESSION['flash_form']);

$flags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
include 'header.php';
?>

<h1>Data Mahasiswa</h1>

<?php if ($sukses): ?><p class="sukses"><?= htmlspecialchars($sukses) ?></p><?php endif; ?>
<?php if ($galat): ?><p class="error"><?= htmlspecialchars($galat) ?></p><?php endif; ?>

<div class="stats">
    <div class="stat"><div class="angka"><?= $total ?></div><div class="label">Total Mahasiswa</div></div>
    <div class="stat"><div class="angka"><?= $aktif ?></div><div class="label">Mahasiswa Aktif</div></div>
    <div class="stat"><div class="angka"><?= count($data) ?></div><div class="label">Ditampilkan</div></div>
</div>

<div class="toolbar">
    <form method="GET">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Cari NIM, nama, atau email...">
        <button class="btn" type="submit">Cari</button>
        <?php if ($q !== ''): ?><a class="reset" href="index.php">Reset</a><?php endif; ?>
    </form>
    <button type="button" class="btn btn-tambah" onclick="bukaModal('tambah')">+ Tambah Mahasiswa</button>
</div>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th><th>NIM</th><th>Nama</th><th>Angkatan</th>
        <th>Email</th><th>Status</th><th>No. Telepon</th><th>Aksi</th>
    </tr>
    <?php foreach ($data as $i => $m): ?>
    <?php
        $status = $m['status'] ?? '';
        $cls = strtolower($status) === 'aktif' ? 'badge-aktif' : 'badge-lain';
    ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($m['nim']) ?></td>
        <td><b><?= htmlspecialchars($m['nama']) ?></b></td>
        <td><?= htmlspecialchars($m['angkatan'] ?? '-') ?></td>
        <td><?= htmlspecialchars($m['email'] ?? '-') ?></td>
        <td><?= $status !== '' ? '<span class="badge ' . $cls . '">' . htmlspecialchars($status) . '</span>' : '-' ?></td>
        <td><?= htmlspecialchars($m['no_telepon'] ?? '-') ?></td>
        <td>
            <div class="aksi">
                <button type="button" class="btn btn-edit"
                        data-mhs="<?= htmlspecialchars(json_encode($m, JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>"
                        onclick="bukaEdit(this)">Edit</button>
                <button type="button" class="btn btn-hapus"
                        data-nim="<?= htmlspecialchars($m['nim'], ENT_QUOTES) ?>"
                        data-nama="<?= htmlspecialchars($m['nama'], ENT_QUOTES) ?>"
                        onclick="bukaHapus(this)">Hapus</button>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (count($data) === 0): ?>
    <tr><td colspan="8" class="kosong">Data tidak ditemukan.</td></tr>
    <?php endif; ?>
</table>
</div>

<!-- POP-UP TAMBAH / EDIT -->
<div class="modal-overlay" id="modal">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-judul">
        <div class="modal-header">
            <h2 id="modal-judul">Tambah Mahasiswa</h2>
            <button type="button" class="modal-x" onclick="tutupModal()" aria-label="Tutup">&times;</button>
        </div>
        <form method="POST" id="form-mhs" action="tambah.php" autocomplete="off">
            <div class="modal-body">
                <p class="error" id="modal-error" hidden></p>
                <div class="form-grid">
                    <div class="field">
                        <label>NIM <span style="color:#dc2626">*</span></label>
                        <input type="text" name="nim" placeholder="contoh: 2405010005" required
                               maxlength="20" inputmode="numeric" pattern="[0-9]{5,20}"
                               title="NIM berupa angka, 5 sampai 20 digit">
                        <small class="hint" id="hint-nim" hidden>NIM tidak bisa diubah karena dipakai di tabel KRS.</small>
                    </div>
                    <div class="field">
                        <label>Nama <span style="color:#dc2626">*</span></label>
                        <input type="text" name="nama" placeholder="Nama lengkap" required maxlength="100">
                    </div>
                    <div class="field">
                        <label>Angkatan <span style="color:#dc2626">*</span></label>
                        <input type="text" name="angkatan" placeholder="contoh: 2024" required
                               maxlength="4" inputmode="numeric" pattern="[0-9]{4}"
                               title="Angkatan 4 digit angka, contoh: 2024">
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="text" name="email" placeholder="nama@email.com">
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <input type="text" name="status" list="daftar-status" placeholder="contoh: aktif">
                        <datalist id="daftar-status">
                            <option value="aktif">
                            <option value="cuti">
                            <option value="lulus">
                            <option value="nonaktif">
                        </datalist>
                    </div>
                    <div class="field">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" placeholder="contoh: 08123456789"
                               inputmode="tel" pattern="[0-9+]{8,15}"
                               title="Angka saja, 8 sampai 15 digit">
                    </div>
                </div>
                <small class="hint" style="margin-top:14px">* wajib diisi</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-batal" onclick="tutupModal()">Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- POP-UP KONFIRMASI HAPUS -->
<div class="modal-overlay" id="modal-hapus">
    <div class="modal modal-kecil" role="alertdialog" aria-modal="true" aria-labelledby="hapus-judul">
        <form method="POST" action="hapus.php">
            <div class="modal-body konfirmasi">
                <div class="ikon-bahaya">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                        <path d="M10 11v6"></path>
                        <path d="M14 11v6"></path>
                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                    </svg>
                </div>
                <h2 id="hapus-judul">Hapus Data Mahasiswa?</h2>
                <p class="konfirmasi-teks">
                    Data <b id="hapus-nama"></b> (NIM <span id="hapus-nim"></span>)
                    akan dihapus permanen dan tidak bisa dikembalikan.
                </p>
                <input type="hidden" name="nim" id="hapus-input-nim">
            </div>
            <div class="modal-footer tengah">
                <button type="button" class="btn btn-batal" id="hapus-batal" onclick="tutupHapus()">Batal</button>
                <button type="submit" class="btn btn-bahaya">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('modal');
const modalHapus = document.getElementById('modal-hapus');
const form = document.getElementById('form-mhs');
const kolom = ['nim', 'nama', 'angkatan', 'email', 'status', 'no_telepon'];

function tampil(el) {
    el.classList.add('show');
    document.body.classList.add('modal-open');
}
function sembunyi(el) {
    el.classList.remove('show');
    if (!document.querySelector('.modal-overlay.show')) {
        document.body.classList.remove('modal-open');
    }
}

/* ---- Tambah / Edit ---- */
function bukaModal(mode, data, pesan) {
    const edit = (mode === 'edit');
    document.getElementById('modal-judul').textContent = edit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
    form.action = edit ? 'edit.php' : 'tambah.php';
    kolom.forEach(function (k) {
        form.elements[k].value = (data && data[k] != null) ? data[k] : '';
    });
    form.elements['nim'].readOnly = edit;
    document.getElementById('hint-nim').hidden = !edit;

    const el = document.getElementById('modal-error');
    el.textContent = pesan || '';
    el.hidden = !pesan;

    tampil(modal);
    setTimeout(function () { form.elements[edit ? 'nama' : 'nim'].focus(); }, 50);
}
function bukaEdit(tombol) {
    bukaModal('edit', JSON.parse(tombol.dataset.mhs));
}
function tutupModal() { sembunyi(modal); }

/* ---- Konfirmasi Hapus ---- */
function bukaHapus(tombol) {
    document.getElementById('hapus-nama').textContent = tombol.dataset.nama;
    document.getElementById('hapus-nim').textContent = tombol.dataset.nim;
    document.getElementById('hapus-input-nim').value = tombol.dataset.nim;
    tampil(modalHapus);
    setTimeout(function () { document.getElementById('hapus-batal').focus(); }, 50);
}
function tutupHapus() { sembunyi(modalHapus); }

/* ---- Tutup lewat klik area gelap dan tombol Esc ---- */
modal.addEventListener('mousedown', function (e) { if (e.target === modal) tutupModal(); });
modalHapus.addEventListener('mousedown', function (e) { if (e.target === modalHapus) tutupHapus(); });
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { tutupModal(); tutupHapus(); }
});
</script>

<?php if ($flash): ?>
<script>
bukaModal(<?= json_encode($flash['mode'], $flags) ?>, <?= json_encode($flash['data'], $flags) ?>, <?= json_encode($flash['error'], $flags) ?>);
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>