<div class="page-head">
    <div><h1>Rekap KP <?= e($laporan->getPeriode()) ?></h1>
        <p class="muted"><span class="mono"><?= e($laporan->getIdLaporan()) ?></span> · dibuat <?= e(format_date($laporan->getTanggalCetak())) ?> · isi mengikuti data terkini</p></div>
    <a class="btn btn-primary" href="<?= e(url('laporan.export', ['id' => $laporan->getIdLaporan()])) ?>">Ekspor CSV</a>
</div>
<div class="summary panel">
    <?php foreach ($laporan->ringkasan() as $label => $jumlah): ?>
        <div><small><?= e($label) ?></small><strong class="mono"><?= $jumlah ?></strong></div>
    <?php endforeach ?>
</div>
<div class="table-wrap"><table>
    <thead><tr><th>NIM / Nama</th><th>Judul / Instansi</th><th>Judul</th><th class="num">ACC</th><th>Sidang</th><th class="num">Nilai</th><th>Kelulusan</th></tr></thead>
    <tbody>
    <?php foreach ($laporan->getBaris() as $row): $kp = $row['kp']; $s = $row['sidang']; ?>
        <tr>
            <td><span class="mono"><?= e($kp->getNim()) ?></span><small><?= e($kp->getNamaMahasiswa()) ?></small></td>
            <td class="wide"><?= e($kp->getJudul()) ?><small><?= e($kp->getInstansi()) ?></small></td>
            <td><?= badge($kp->getStatusJudul()) ?></td>
            <td class="num"><?= $kp->getJumlahBimbinganAcc() ?></td>
            <td><?= badge($s?->getStatusSidang() ?? 'BELUM') ?></td>
            <td class="num"><?= e(format_score($s?->getNilaiAkhir())) ?></td>
            <td><?= badge($s?->getStatusKelulusan() ?? 'BELUM DINILAI') ?></td>
        </tr>
    <?php endforeach ?>
    <?php if ($laporan->getBaris() === []): ?><tr><td colspan="7" class="empty">Tidak ada pengajuan KP pada periode ini.</td></tr><?php endif ?>
    </tbody>
</table></div>
<p><a href="<?= e(url('laporan.index')) ?>">Kembali ke arsip</a></p>
