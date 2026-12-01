<?php
$acc = $kp?->getJumlahBimbinganAcc() ?? 0;
$min = App\Models\KerjaPraktik::MIN_BIMBINGAN;
?>
<div class="page-head">
    <div>
        <h1>Beranda</h1>
        <p class="muted"><span class="mono"><?= e($user->getNim()) ?></span> · <?= e($user->getProdi()) ?> · Angkatan <?= $user->getAngkatan() ?></p>
    </div>
    <?php if (!$kp): ?><a class="btn btn-primary" href="<?= e(url('kp.create')) ?>">Ajukan judul KP</a><?php endif ?>
</div>
<?php if (!$kp): ?>
    <div class="panel">
        <p>Belum ada pengajuan KP yang aktif. Mulai dengan mengajukan judul.</p>
        <?php if ($riwayat > 0): ?><p><a href="<?= e(url('kp.index', ['status' => 'DITOLAK'])) ?>">Lihat <?= $riwayat ?> pengajuan yang ditolak</a></p><?php endif ?>
    </div>
<?php else: ?>
    <h2><?= e($kp->getJudul()) ?></h2>
    <p class="muted"><?= e($kp->getInstansi()) ?></p>
    <ol class="steps">
        <li>
            <div><strong>Judul</strong><small>Dosen PA: <?= e($kp->getNamaDosenPA()) ?></small></div>
            <?= badge($kp->getStatusJudul()) ?>
            <a href="<?= e(url('kp.show', ['id' => $kp->getIdKP()])) ?>">Detail</a>
        </li>
        <li>
            <div><strong>Proposal</strong><small><?= $proposal ? 'Versi ' . $proposal->getVersi() . ', ' . e(format_date($proposal->getTanggalUpload())) : 'Belum diunggah' ?></small></div>
            <?= badge($proposal ? 'SELESAI' : 'BELUM') ?>
            <a href="<?= e(url('proposal.index')) ?>">Buka</a>
        </li>
        <li>
            <div><strong>Bimbingan</strong><small><?= $acc ?> ACC (minimal <?= $min ?>)</small></div>
            <?= badge($kp->getStatusBimbinganValid() ? 'VALID' : 'BELUM') ?>
            <a href="<?= e(url('bimbingan.index')) ?>">Buka</a>
        </li>
        <li>
            <div><strong>Sidang</strong><small><?= $sidang?->getTanggal() ? e(format_date($sidang->getTanggal()) . ', ' . $sidang->getRuang()) : 'Belum ada jadwal' ?></small></div>
            <?= badge($sidang?->getStatusSidang() ?? 'BELUM') ?>
            <a href="<?= e(url('sidang.index')) ?>">Buka</a>
        </li>
        <li>
            <div><strong>Kelulusan</strong><small>Nilai akhir: <?= e(format_score($sidang?->getNilaiAkhir())) ?></small></div>
            <?= badge($sidang?->getStatusKelulusan() ?? 'BELUM DINILAI') ?>
            <a href="<?= e(url('nilai.mine')) ?>">Buka</a>
        </li>
    </ol>
<?php endif ?>
