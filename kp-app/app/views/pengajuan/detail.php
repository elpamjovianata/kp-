<header class="page-head">
    <a class="back" href="<?= e(url('pengajuan')) ?>">Kembali ke daftar</a>
    <h1><?= e($p->judulKP) ?></h1>
    <p><?= badge($p->status) ?></p>
</header>
<dl class="facts">
    <dt>Mahasiswa</dt><dd><?= e($p->info['nama_mahasiswa']) ?> <span class="mono"><?= e($p->info['nim']) ?></span></dd>
    <dt>Program studi</dt><dd><?= e($p->info['program_studi']) ?></dd>
    <dt>Perusahaan</dt><dd><?= e($p->namaPerusahaan) ?></dd>
    <dt>Tanggal pengajuan</dt><dd><?= e(tgl($p->tanggalPengajuan)) ?></dd>
    <?php if ($p->catatan): ?><dt>Catatan</dt><dd><?= nl2br(e($p->catatan)) ?></dd><?php endif ?>
</dl>
<?php if ($p->status === 'Menunggu'): ?>
<div class="split">
    <section class="panel">
        <h2>Setujui</h2>
        <p class="muted">Status menjadi Disetujui dan mahasiswa dapat memulai bimbingan.</p>
        <form method="post" action="<?= e(url('pengajuan.putuskan')) ?>" data-confirm="Setujui pengajuan ini?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p->idPengajuan ?>">
            <button class="btn btn-primary" name="keputusan" value="setuju">Setujui (ACC)</button>
        </form>
    </section>
    <section class="panel">
        <h2>Tolak</h2>
        <form method="post" action="<?= e(url('pengajuan.putuskan')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p->idPengajuan ?>">
            <label for="catatan">Catatan penolakan</label>
            <textarea id="catatan" name="catatan" rows="4" maxlength="1000" required<?= invalid($errors, 'catatan') ?>><?= e(old($old, 'catatan')) ?></textarea>
            <p class="help">Jelaskan yang perlu diperbaiki, 10–1000 karakter.</p>
            <?= field_error($errors, 'catatan') ?>
            <button class="btn btn-danger" name="keputusan" value="tolak">Tolak pengajuan</button>
        </form>
    </section>
</div>
<?php endif ?>
