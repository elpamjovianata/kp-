<?php $n = $s->nilai(); ?>
<header class="page-head">
    <a class="back" href="<?= e(url('sidang')) ?>">Kembali ke daftar</a>
    <h1>Sidang <?= e($s->info['nama_mahasiswa']) ?></h1>
    <p><?= badge($s->statusSidang) ?></p>
</header>
<dl class="facts">
    <dt>NIM</dt><dd class="mono"><?= e($s->info['nim']) ?></dd>
    <dt>Program studi</dt><dd><?= e($s->info['program_studi']) ?></dd>
    <dt>Tanggal sidang</dt><dd><?= e(tgl($s->tanggalSidang)) ?></dd>
    <?php if ($n): ?>
        <dt>Nilai</dt><dd><span class="mono"><?= e(angka($n->nilai)) ?></span> <?= badge($n->statusKelulusan) ?></dd>
        <dt>Tanggal input</dt><dd><?= e(tgl($n->tanggalInput)) ?></dd>
    <?php endif ?>
</dl>
<?php if ($s->statusSidang === 'Terdaftar'): ?>
<section class="panel">
    <h2>Pelaksanaan sidang</h2>
    <?php if ($s->tanggalSidang > new DateTimeImmutable('today')): ?>
        <p class="muted">Dapat ditandai dilaksanakan mulai <?= e(tgl($s->tanggalSidang)) ?>.</p>
    <?php else: ?>
        <p class="muted">Tandai setelah sidang berlangsung untuk membuka input nilai.</p>
        <form method="post" action="<?= e(url('sidang.laksanakan')) ?>" data-confirm="Tandai sidang sudah dilaksanakan? Jadwal tidak dapat diubah lagi.">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s->idSidang ?>">
            <button class="btn btn-primary">Tandai dilaksanakan</button>
        </form>
    <?php endif ?>
</section>
<?php elseif ($n?->idRekap !== null && $n !== null): ?>
    <div class="alert alert-info">Nilai sudah masuk rekap Koordinator dan terkunci.</div>
<?php else: ?>
<section class="panel">
    <h2><?= $n ? 'Perbaiki nilai' : 'Input nilai sidang' ?></h2>
    <form method="post" action="<?= e(url('sidang.nilai')) ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s->idSidang ?>">
        <label for="nilai">Nilai</label>
        <input id="nilai" name="nilai" class="mono short" inputmode="decimal" maxlength="6" required value="<?= e($old ? old($old, 'nilai') : ($n ? angka($n->nilai) : '')) ?>"<?= invalid($errors, 'nilai') ?>>
        <p class="help">0–100, maksimal dua desimal. Lulus bila lebih dari 56.</p>
        <?= field_error($errors, 'nilai') ?>
        <button class="btn btn-primary">Simpan nilai</button>
    </form>
    <?php if ($n): ?>
        <form class="danger-zone" method="post" action="<?= e(url('sidang.nilai.hapus')) ?>" data-confirm="Hapus nilai ini?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s->idSidang ?>">
            <button class="btn btn-danger">Hapus nilai</button>
        </form>
    <?php endif ?>
</section>
<?php endif ?>
