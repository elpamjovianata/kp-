<div class="page-head">
    <h1><?= $user->getRole() === 'dosen_penguji' ? 'Sidang yang diuji' : 'Sidang KP' ?></h1>
    <?php if ($kp && !$sudahDiajukan && $kp->getStatusJudul() === 'DISETUJUI' && $kp->getStatusBimbinganValid()): ?>
        <form method="post" action="<?= e(url('sidang.apply')) ?>"><?= csrf_field() ?><button class="btn btn-primary">Ajukan sidang</button></form>
    <?php endif ?>
</div>
<?php if ($user->getRole() === 'mahasiswa' && !$sudahDiajukan && !($kp?->getStatusBimbinganValid())): ?>
    <p class="note">Sidang hanya dapat diajukan setelah judul disetujui dan minimal <?= App\Models\KerjaPraktik::MIN_BIMBINGAN ?> bimbingan di-ACC.
        Saat ini: <?= $kp?->getJumlahBimbinganAcc() ?? 0 ?> ACC.</p>
<?php endif ?>
<?php $options = App\Models\SidangKP::STATUS; require BASE_PATH . '/views/partials/filter_status.php' ?>
<div class="table-wrap">
    <table>
        <thead><tr><th>NIM / Nama</th><th>Judul</th><th class="date">Tanggal</th><th>Ruang</th><th class="num">Nilai</th><th>Status</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $s): ?>
            <tr>
                <td><span class="mono"><?= e($s->getNim()) ?></span><small><?= e($s->getNamaMahasiswa()) ?></small></td>
                <td class="wide"><?= e($s->getJudul()) ?></td>
                <td class="date"><?= e(format_date($s->getTanggal())) ?></td>
                <td><?= e($s->getRuang() ?? '—') ?></td>
                <td class="num"><?= e(format_score($s->getNilaiAkhir())) ?></td>
                <td><?= badge($s->getStatusSidang()) ?><?php if ($s->getStatusSidang() === 'SELESAI'): ?> <?= badge($s->getStatusKelulusan()) ?><?php endif ?></td>
                <td class="actions"><a href="<?= e(url('sidang.show', ['id' => $s->getIdSidang()])) ?>">Detail</a></td>
            </tr>
        <?php endforeach ?>
        <?php if ($daftar === []): ?><tr><td colspan="7" class="empty">Belum ada data sidang.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?php require BASE_PATH . '/views/partials/pager.php' ?>
