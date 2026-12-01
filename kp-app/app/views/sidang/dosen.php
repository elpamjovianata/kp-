<header class="page-head"><h1>Sidang dan nilai KP</h1><p class="muted">Mahasiswa yang Anda uji.</p></header>
<?php $halamanTab = 'sidang'; $pilihan = ['semua' => 'Semua', 'Terdaftar' => 'Terdaftar', 'Dilaksanakan' => 'Menunggu nilai', 'Dinilai' => 'Dinilai']; require APP_PATH . '/views/layouts/tabs.php'; ?>
<?php if (!$daftar): ?><p class="empty">Tidak ada sidang pada filter ini.</p><?php else: ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal sidang</th><th>Mahasiswa</th><th>Status</th><th class="right">Nilai</th><th>Kelulusan</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $s): $n = $s->nilai(); ?>
            <tr>
                <td data-label="Tanggal" class="nowrap"><?= e(tgl($s->tanggalSidang)) ?></td>
                <td data-label="Mahasiswa"><div><?= e($s->info['nama_mahasiswa']) ?><small class="mono"><?= e($s->info['nim']) ?></small></div></td>
                <td data-label="Status"><?= badge($s->statusSidang) ?></td>
                <td data-label="Nilai" class="right mono"><?= $n ? e(angka($n->nilai)) : '—' ?></td>
                <td data-label="Kelulusan"><?= badge($n?->statusKelulusan ?? 'Belum dinilai') ?></td>
                <td data-label="Aksi" class="right"><a class="btn btn-small" href="<?= e(url('sidang.detail', ['id' => $s->idSidang])) ?>">Buka</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>
