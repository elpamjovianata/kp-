<header class="page-head">
    <a class="back" href="<?= e(url('bimbingan')) ?>">Kembali ke daftar</a>
    <h1><?= e($b->materi) ?></h1>
    <p><?= badge($b->status) ?></p>
</header>
<dl class="facts">
    <dt>Mahasiswa</dt><dd><?= e($b->info['nama_mahasiswa']) ?> <span class="mono"><?= e($b->info['nim']) ?></span></dd>
    <dt>Tanggal</dt><dd><?= e(tgl($b->tanggalBimbingan)) ?></dd>
    <dt>Bimbingan selesai</dt><dd><span class="mono"><?= $jumlah ?></span> dari minimal <?= Bimbingan::MINIMAL ?></dd>
</dl>
<?php if ($b->status === 'Diajukan'): ?>
<section class="panel">
    <h2>Konfirmasi jadwal</h2>
    <form method="post" action="<?= e(url('bimbingan.konfirmasi')) ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $b->idBimbingan ?>">
        <label for="tanggalBimbingan">Tanggal bimbingan</label>
        <input type="date" id="tanggalBimbingan" name="tanggalBimbingan" min="<?= date('Y-m-d') ?>" required value="<?= e($old ? old($old, 'tanggalBimbingan') : max($b->tanggalBimbingan->format('Y-m-d'), date('Y-m-d'))) ?>"<?= invalid($errors, 'tanggalBimbingan') ?>>
        <p class="help">Ubah bila Anda perlu menjadwalkan di hari lain.</p>
        <?= field_error($errors, 'tanggalBimbingan') ?>
        <button class="btn btn-primary">Konfirmasi bimbingan</button>
    </form>
</section>
<?php else: ?>
<section class="panel">
    <h2>Hasil bimbingan</h2>
    <?php if ($b->tanggalBimbingan > new DateTimeImmutable('today')): ?>
        <p class="muted">Hasil dapat dicatat mulai <?= e(tgl($b->tanggalBimbingan)) ?>.</p>
    <?php else: ?>
    <form method="post" action="<?= e(url('bimbingan.catat')) ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $b->idBimbingan ?>">
        <label for="hasilBimbingan">Arahan dan evaluasi</label>
        <textarea id="hasilBimbingan" name="hasilBimbingan" rows="6" maxlength="2000" required<?= invalid($errors, 'hasilBimbingan') ?>><?= e($old ? old($old, 'hasilBimbingan') : $b->hasilBimbingan) ?></textarea>
        <p class="help">10–2000 karakter. Menyimpan akan menandai bimbingan sebagai Selesai.</p>
        <?= field_error($errors, 'hasilBimbingan') ?>
        <button class="btn btn-primary"><?= $b->status === 'Selesai' ? 'Simpan perubahan' : 'Simpan hasil' ?></button>
    </form>
    <?php endif ?>
</section>
<?php endif ?>
