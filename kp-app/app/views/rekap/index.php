<header class="page-head"><h1>Rekap nilai</h1><p class="muted">Rekap mencakup nilai yang belum pernah direkap. Setelah disimpan, nilai terkunci.</p></header>
<?php if ($belum): ?>
<section>
    <div class="alert alert-info"><?= count($belum) ?> nilai belum diinput Dosen Penguji:</div>
    <?php $baris = $belum; require APP_PATH . '/views/layouts/tabel_nilai.php'; ?>
</section>
<?php endif ?>
<section>
    <h2>Pratinjau rekap baru</h2>
    <?php if (!$pratinjau->anggota()): ?>
        <p class="empty">Tidak ada nilai baru untuk direkap.</p>
    <?php else: $rekap = $pratinjau; $baris = $pratinjau->anggota(); require APP_PATH . '/views/layouts/ringkasan.php'; require APP_PATH . '/views/layouts/tabel_nilai.php'; ?>
        <form class="confirm-bar" method="post" action="<?= e(url('rekap.simpan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="sidik" value="<?= e($pratinjau->sidik()) ?>">
            <?php if ($belum): ?>
                <label class="check"><input type="checkbox" name="setuju" value="1" required> Rekap nilai yang tersedia saja; <?= count($belum) ?> nilai yang belum masuk direkap kemudian.</label>
            <?php endif ?>
            <button class="btn btn-primary">Simpan rekap</button>
        </form>
    <?php endif ?>
</section>
<section>
    <h2>Rekap tersimpan</h2>
    <?php if (!$tersimpan): ?><p class="empty">Belum ada rekap.</p><?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Tanggal</th><th>Dibuat oleh</th><th class="right">Mahasiswa</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($tersimpan as $r): ?>
                <tr>
                    <td data-label="ID" class="mono">RK-<?= str_pad((string) $r->idRekap, 4, '0', STR_PAD_LEFT) ?></td>
                    <td data-label="Tanggal"><?= e(tgl($r->tanggalRekap)) ?></td>
                    <td data-label="Dibuat oleh"><?= e($r->namaKoordinator) ?></td>
                    <td data-label="Mahasiswa" class="right mono"><?= $r->jumlahMahasiswa ?></td>
                    <td data-label="Aksi" class="right"><a class="btn btn-small" href="<?= e(url('rekap.detail', ['id' => $r->idRekap])) ?>">Lihat</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?php endif ?>
</section>
