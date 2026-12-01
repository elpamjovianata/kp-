<?php
$val = static fn (string $name, string $default) => $old[$name] ?? $default;
$dipilih = $val('id_dosen_pembimbing', $kp?->getIdDosenPembimbing() ?? '');
?>
<div class="page-head"><h1><?= e($title) ?></h1></div>
<form class="panel stack narrow" method="post" action="<?= e($kp ? url('kp.edit', ['id' => $kp->getIdKP()]) : url('kp.create')) ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="judul">Judul KP</label>
        <input id="judul" name="judul" value="<?= e($val('judul', $kp?->getJudul() ?? '')) ?>" minlength="10" maxlength="200" required>
        <p class="help">10–200 karakter.</p>
        <?= field_error($errors, 'judul') ?>
    </div>
    <div class="field">
        <label for="instansi">Instansi tempat KP</label>
        <input id="instansi" name="instansi" value="<?= e($val('instansi', $kp?->getInstansi() ?? '')) ?>" minlength="3" maxlength="150" required>
        <?= field_error($errors, 'instansi') ?>
    </div>
    <div class="field">
        <label for="pembimbing">Dosen pembimbing</label>
        <select id="pembimbing" name="id_dosen_pembimbing" required>
            <option value="">Pilih dosen</option>
            <?php foreach ($pembimbing as $d): ?>
                <option value="<?= e($d->getIdUser()) ?>"<?= $dipilih === $d->getIdUser() ? ' selected' : '' ?>><?= e($d->getNama() . ' — ' . $d->getBidangKeahlian()) ?></option>
            <?php endforeach ?>
        </select>
        <?= field_error($errors, 'id_dosen_pembimbing') ?>
    </div>
    <div class="row">
        <button class="btn btn-primary" type="submit"><?= $kp ? 'Simpan perubahan' : 'Kirim pengajuan' ?></button>
        <a href="<?= e(url('kp.index')) ?>">Kembali</a>
    </div>
</form>
