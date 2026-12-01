<div class="page-head"><h1>Nilai &amp; kelulusan</h1></div>
<?php if (!$terbaru): ?>
    <div class="panel">Belum ada sidang, sehingga nilai belum tersedia.</div>
<?php elseif ($terbaru->getStatusSidang() !== 'SELESAI'): ?>
    <div class="panel"><p><?= e($terbaru->getJudul()) ?></p><p>Nilai belum tersedia. Status sidang: <?= badge($terbaru->getStatusSidang()) ?></p></div>
<?php else: ?>
    <p class="muted"><?= e($terbaru->getJudul()) ?></p>
    <div class="summary panel">
        <div><small>Nilai akhir</small><strong class="score mono"><?= e(format_score($terbaru->getNilaiAkhir())) ?></strong></div>
        <div><small>Status kelulusan</small><?= badge($terbaru->getStatusKelulusan()) ?></div>
        <div><small>Tanggal sidang</small><strong><?= e(format_date($terbaru->getTanggal())) ?></strong></div>
    </div>
    <h2>Rincian penguji</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Penguji</th><th>Catatan</th><th class="num">Nilai</th></tr></thead>
        <tbody><?php foreach ($penguji as $p): ?>
            <tr><td><?= e($p['nama']) ?></td><td class="wide pre"><?= e($p['catatan'] ?? '—') ?></td><td class="num"><?= e(format_score((float) $p['nilai_angka'])) ?></td></tr>
        <?php endforeach ?></tbody>
    </table></div>
<?php endif ?>
<?php if ($riwayat): ?>
    <h2>Sidang sebelumnya</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Judul</th><th class="date">Tanggal</th><th class="num">Nilai</th><th>Status</th></tr></thead>
        <tbody><?php foreach ($riwayat as $s): ?>
            <tr><td class="wide"><?= e($s->getJudul()) ?></td><td class="date"><?= e(format_date($s->getTanggal())) ?></td><td class="num"><?= e(format_score($s->getNilaiAkhir())) ?></td><td><?= badge($s->getStatusKelulusan()) ?></td></tr>
        <?php endforeach ?></tbody>
    </table></div>
<?php endif ?>
