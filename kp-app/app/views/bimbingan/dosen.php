<header class="page-head"><h1>Bimbingan mahasiswa</h1><p class="muted">Konfirmasi permintaan, lalu catat hasil setelah bimbingan berlangsung.</p></header>
<?php $halamanTab = 'bimbingan'; $pilihan = ['semua' => 'Semua', 'Diajukan' => 'Diajukan', 'Terjadwal' => 'Terjadwal', 'Selesai' => 'Selesai']; require APP_PATH . '/views/layouts/tabs.php'; ?>
<?php if (!$daftar): ?><p class="empty">Tidak ada bimbingan pada filter ini.</p><?php else: ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Materi</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $b): ?>
            <tr>
                <td data-label="Tanggal" class="nowrap"><?= e(tgl($b->tanggalBimbingan)) ?></td>
                <td data-label="Mahasiswa"><div><?= e($b->info['nama_mahasiswa']) ?><small class="mono"><?= e($b->info['nim']) ?></small></div></td>
                <td data-label="Materi"><?= e($b->materi) ?></td>
                <td data-label="Status"><?= badge($b->status) ?></td>
                <td data-label="Aksi" class="right"><a class="btn btn-small" href="<?= e(url('bimbingan.detail', ['id' => $b->idBimbingan])) ?>"><?= ['Diajukan' => 'Konfirmasi', 'Terjadwal' => 'Catat hasil', 'Selesai' => 'Lihat / ubah'][$b->status] ?></a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>
