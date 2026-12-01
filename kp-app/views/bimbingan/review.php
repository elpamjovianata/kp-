<div class="page-head"><div><h1>Tinjau bimbingan</h1><p class="muted"><?= e($bimbingan->getNamaMahasiswa()) ?> · <span class="mono"><?= e($bimbingan->getNim()) ?></span></p></div></div>
<dl class="facts panel">
    <dt>Judul KP</dt><dd><?= e($kp->getJudul()) ?></dd>
    <dt>Tanggal</dt><dd><?= e(format_date($bimbingan->getTanggal())) ?></dd>
    <dt>Materi</dt><dd class="pre"><?= e($bimbingan->getMateri()) ?></dd>
    <dt>Status</dt><dd><?= badge($bimbingan->getLabelStatus()) ?></dd>
    <dt>Total ACC</dt><dd class="mono"><?= $kp->getJumlahBimbinganAcc() ?></dd>
</dl>
<?php if (!$bimbingan->getStatusAcc()): ?>
    <form class="panel stack narrow" method="post" action="<?= e(url('bimbingan.review', ['id' => $bimbingan->getIdBimbingan()])) ?>">
        <?= csrf_field() ?>
        <div class="field">
            <label for="catatan">Catatan revisi</label>
            <textarea id="catatan" name="catatan_revisi" rows="4" maxlength="1000"><?= e($old['catatan_revisi'] ?? $bimbingan->getCatatanRevisi() ?? '') ?></textarea>
            <p class="help">Wajib untuk meminta revisi, opsional saat ACC. ACC tidak dapat dibatalkan.</p>
            <?= field_error($errors, 'catatan_revisi') ?>
        </div>
        <div class="row">
            <button class="btn btn-primary" name="aksi" value="acc">ACC bimbingan</button>
            <button class="btn" name="aksi" value="revisi">Minta revisi</button>
        </div>
    </form>
<?php endif ?>
<p><a href="<?= e(url('bimbingan.index')) ?>">Kembali ke daftar</a></p>
