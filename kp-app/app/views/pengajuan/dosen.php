<header class="page-head"><h1>Pemeriksaan pengajuan KP</h1><p class="muted">Pengajuan yang ditujukan kepada Anda.</p></header>
<?php $halamanTab = 'pengajuan'; $pilihan = ['semua' => 'Semua', 'Menunggu' => 'Menunggu', 'Disetujui' => 'Disetujui', 'Ditolak' => 'Ditolak']; require APP_PATH . '/views/layouts/tabs.php'; ?>
<?php if (!$daftar): ?>
    <p class="empty">Tidak ada pengajuan pada filter ini.</p>
<?php else: ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Judul dan perusahaan</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $p): ?>
            <tr>
                <td data-label="Tanggal" class="nowrap"><?= e(tgl($p->tanggalPengajuan)) ?></td>
                <td data-label="Mahasiswa"><div><?= e($p->info['nama_mahasiswa']) ?><small class="mono"><?= e($p->info['nim']) ?></small></div></td>
                <td data-label="Judul"><div><?= e($p->judulKP) ?><small><?= e($p->namaPerusahaan) ?></small></div></td>
                <td data-label="Status"><?= badge($p->status) ?></td>
                <td data-label="Aksi" class="right"><a class="btn btn-small" href="<?= e(url('pengajuan.detail', ['id' => $p->idPengajuan])) ?>"><?= $p->status === 'Menunggu' ? 'Periksa' : 'Lihat' ?></a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>
