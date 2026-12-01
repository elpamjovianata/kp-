<div class="page-head"><h1>Bimbingan</h1></div>
<?php if (!$kp || $kp->getStatusJudul() !== 'DISETUJUI'): ?>
    <div class="panel">Bimbingan tersedia setelah judul KP disetujui Dosen PA. <a href="<?= e(url('kp.index')) ?>">Lihat status judul</a></div>
<?php else: ?>
    <div class="summary panel">
        <div><small>Pembimbing</small><strong><?= e($kp->getNamaDosenPembimbing()) ?></strong></div>
        <div><small>Sudah ACC</small><strong class="mono"><?= $kp->getJumlahBimbinganAcc() ?> / <?= App\Models\KerjaPraktik::MIN_BIMBINGAN ?></strong></div>
        <div><small>Syarat sidang</small><?= badge($kp->getStatusBimbinganValid() ? 'VALID' : 'BELUM') ?></div>
    </div>
    <?php if ($bisaTambah): ?>
        <h2>Ajukan bimbingan</h2>
        <form class="panel stack narrow" method="post" action="<?= e(url('bimbingan.create')) ?>">
            <?php require BASE_PATH . '/views/bimbingan/fields.php' ?>
            <div><button class="btn btn-primary">Ajukan bimbingan</button></div>
        </form>
    <?php endif ?>
    <h2>Riwayat</h2>
    <?php $options = ['MENUNGGU', 'PERLU REVISI', 'ACC']; require BASE_PATH . '/views/partials/filter_status.php' ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th class="date">Tanggal</th><th>Materi</th><th>Catatan pembimbing</th><th>Status</th><th><span class="sr">Aksi</span></th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $b): ?>
                <tr>
                    <td class="date"><?= e(format_date($b->getTanggal())) ?></td>
                    <td class="wide pre"><?= e($b->getMateri()) ?></td>
                    <td class="wide pre"><?= e($b->getCatatanRevisi() ?? '—') ?></td>
                    <td><?= badge($b->getLabelStatus()) ?></td>
                    <td class="actions">
                        <?php if (!$b->getStatusAcc() && $bisaTambah): ?>
                            <a href="<?= e(url('bimbingan.edit', ['id' => $b->getIdBimbingan()])) ?>"><?= $b->getCatatanRevisi() ? 'Revisi' : 'Ubah' ?></a>
                            <details class="confirm inline">
                                <summary>Hapus</summary>
                                <form method="post" action="<?= e(url('bimbingan.delete')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($b->getIdBimbingan()) ?>">
                                    <button class="btn btn-danger">Ya, hapus</button>
                                </form>
                            </details>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if ($daftar === []): ?><tr><td colspan="5" class="empty">Belum ada data bimbingan.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
    <?php require BASE_PATH . '/views/partials/pager.php' ?>
<?php endif ?>
