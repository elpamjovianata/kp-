<?php
$ubah = $mode === 'ubah';
$v = fn($k, $d = '') => old($k, $b[$k] ?? $d);
$aksi = $ubah ? url('bimbingan/update', ['id' => $b['id_bimbingan']]) : url('bimbingan/store');
?>
<div class="page-head">
  <div>
    <h1><?= e($title) ?></h1>
    <p>Permintaan dikirim ke dosen pembimbing Anda. Dosen akan mengonfirmasi, lalu mencatat hasil setelah bimbingan.</p>
  </div>
</div>
<div class="panel">
  <form method="post" action="<?= e($aksi) ?>" class="form">
    <?= csrf_field() ?>
    <div class="field">
      <label for="tanggal_bimbingan">Tanggal bimbingan</label>
      <input type="date" id="tanggal_bimbingan" name="tanggal_bimbingan" value="<?= e($v('tanggal_bimbingan', date('Y-m-d'))) ?>" required>
    </div>
    <div class="field">
      <label for="topik">Topik yang dibahas</label>
      <input type="text" id="topik" name="topik" maxlength="200" value="<?= e($v('topik')) ?>" required>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= $ubah ? 'Simpan perubahan' : 'Kirim permintaan' ?></button>
      <a class="btn" href="<?= e(url('bimbingan/index')) ?>">Batal</a>
    </div>
  </form>
</div>
