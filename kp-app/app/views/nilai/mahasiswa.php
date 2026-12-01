<header class="page-head"><h1>Nilai KP</h1><p class="muted">Lulus bila nilai lebih dari 56.</p></header>
<?php $ada = array_filter($daftar, fn (SidangKP $s) => $s->nilai() !== null); ?>
<?php if (!$ada): ?>
    <p class="empty">Belum ada hasil penilaian. Hasil tampil setelah Dosen Penguji menginput nilai.</p>
<?php else: ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal sidang</th><th>Dosen Penguji</th><th class="right">Nilai</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($ada as $s): ?>
            <tr>
                <td data-label="Tanggal"><?= e(tgl($s->tanggalSidang)) ?></td>
                <td data-label="Penguji"><?= e($s->info['nama_dosen']) ?></td>
                <td data-label="Nilai" class="right mono"><?= e(angka($s->nilai()->nilai)) ?></td>
                <td data-label="Status"><?= badge($s->nilai()->statusKelulusan) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>
