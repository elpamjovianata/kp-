<div class="page-head"><h1>Laporan rekap</h1></div>
<form class="panel stack narrow" method="post" action="<?= e(url('laporan.generate')) ?>">
    <?= csrf_field() ?>
    <div class="field short">
        <label for="periode">Periode pengajuan</label>
        <input id="periode" name="periode" class="mono" required maxlength="7" value="<?= e($old['periode'] ?? today()->format('Y')) ?>">
        <p class="help">Tahun (2026) atau tahun-bulan (2026-09).</p>
        <?= field_error($errors, 'periode') ?>
    </div>
    <div><button class="btn btn-primary">Buat laporan</button></div>
</form>
<h2>Arsip</h2>
<div class="table-wrap"><table>
    <thead><tr><th>ID laporan</th><th>Periode</th><th class="date">Tanggal cetak</th><th><span class="sr">Aksi</span></th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $l): ?>
        <tr>
            <td class="mono"><?= e($l->getIdLaporan()) ?></td>
            <td class="mono"><?= e($l->getPeriode()) ?></td>
            <td class="date"><?= e(format_date($l->getTanggalCetak())) ?></td>
            <td class="actions">
                <a href="<?= e(url('laporan.show', ['id' => $l->getIdLaporan()])) ?>">Lihat</a>
                <a href="<?= e(url('laporan.export', ['id' => $l->getIdLaporan()])) ?>">Ekspor CSV</a>
                <details class="confirm inline"><summary>Hapus</summary>
                    <form method="post" action="<?= e(url('laporan.delete')) ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($l->getIdLaporan()) ?>">
                        <button class="btn btn-danger">Ya, hapus</button>
                    </form>
                </details>
            </td>
        </tr>
    <?php endforeach ?>
    <?php if ($daftar === []): ?><tr><td colspan="4" class="empty">Belum ada laporan.</td></tr><?php endif ?>
    </tbody>
</table></div>
<?php require BASE_PATH . '/views/partials/pager.php' ?>
