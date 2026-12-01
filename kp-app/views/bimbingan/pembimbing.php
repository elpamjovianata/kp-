<div class="page-head"><h1>Bimbingan mahasiswa</h1></div>
<?php $options = ['MENUNGGU', 'PERLU REVISI', 'ACC']; require BASE_PATH . '/views/partials/filter_status.php' ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>NIM / Nama</th><th class="date">Tanggal</th><th>Materi</th><th>Status</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $b): ?>
            <tr>
                <td><span class="mono"><?= e($b->getNim()) ?></span><small><?= e($b->getNamaMahasiswa()) ?></small></td>
                <td class="date"><?= e(format_date($b->getTanggal())) ?></td>
                <td class="wide pre"><?= e($b->getMateri()) ?></td>
                <td><?= badge($b->getLabelStatus()) ?></td>
                <td class="actions"><?php if (!$b->getStatusAcc()): ?><a href="<?= e(url('bimbingan.review', ['id' => $b->getIdBimbingan()])) ?>">Tinjau</a><?php endif ?></td>
            </tr>
        <?php endforeach ?>
        <?php if ($daftar === []): ?><tr><td colspan="5" class="empty">Tidak ada bimbingan pada filter ini.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?php require BASE_PATH . '/views/partials/pager.php' ?>
