<?= csrf_field() ?>
<div class="field short">
    <label for="tanggal">Tanggal bimbingan</label>
    <input id="tanggal" type="date" name="tanggal" required
           min="<?= e($kp->getTanggalPengajuan()->format('Y-m-d')) ?>" max="<?= e(today()->format('Y-m-d')) ?>"
           value="<?= e($old['tanggal'] ?? (isset($bimbingan) ? $bimbingan->getTanggal()->format('Y-m-d') : today()->format('Y-m-d'))) ?>">
    <?= field_error($errors, 'tanggal') ?>
</div>
<div class="field">
    <label for="materi">Materi yang dibahas</label>
    <textarea id="materi" name="materi" rows="3" minlength="5" maxlength="1000" required><?= e($old['materi'] ?? (isset($bimbingan) ? $bimbingan->getMateri() : '')) ?></textarea>
    <p class="help">5–1000 karakter.</p>
    <?= field_error($errors, 'materi') ?>
</div>
