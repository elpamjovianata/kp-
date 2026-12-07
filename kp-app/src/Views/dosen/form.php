<?php
$ubah = $mode === 'ubah';
$v = fn($k) => old($k, $d[$k] ?? '');
$aksi = $ubah ? url('dosen/update', ['nip' => $d['nip']]) : url('dosen/store');
?>
<div class="page-head">
  <div>
    <h1><?= e($title) ?></h1>
    <?php if (!$ubah): ?><p>Akun login dibuat otomatis: username dan password awal sama dengan NIP.</p><?php endif; ?>
  </div>
</div>
<div class="panel">
  <form method="post" action="<?= e($aksi) ?>" class="form">
    <?= csrf_field() ?>
    <div class="field">
      <label for="nip">NIP</label>
      <input type="text" id="nip" name="nip" maxlength="20" value="<?= e($v('nip')) ?>" <?= $ubah ? 'readonly' : 'required' ?>>
    </div>
    <div class="field">
      <label for="nama">Nama lengkap dan gelar</label>
      <input type="text" id="nama" name="nama" maxlength="100" value="<?= e($v('nama')) ?>" required>
    </div>
    <div class="grid-2">
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?= e($v('email')) ?>" required>
      </div>
      <div class="field">
        <label for="no_hp">No. HP</label>
        <input type="text" id="no_hp" name="no_hp" inputmode="tel" maxlength="15" value="<?= e($v('no_hp')) ?>">
      </div>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= $ubah ? 'Simpan perubahan' : 'Daftarkan dosen' ?></button>
      <a class="btn" href="<?= e(url('dosen/index')) ?>">Batal</a>
    </div>
  </form>
</div>
