<?php
$ubah = $mode === 'ubah';
$v = fn($k) => old($k, $p[$k] ?? '');
$aksi = $ubah ? url('pengajuan/update', ['id' => $p['id_pengajuan']]) : url('pengajuan/store', $dari ? ['dari' => $dari] : []);
?>
<div class="page-head">
  <div>
    <h1><?= e($title) ?></h1>
    <p><?= $ubah ? 'Anda dapat mengubah selama belum diperiksa Dosen PA.' : ($dari ? 'Data dari pengajuan sebelumnya sudah terisi. Perbaiki sesuai catatan Dosen PA.' : 'Pengajuan akan diteruskan ke Dosen PA Anda.') ?></p>
  </div>
</div>
<div class="panel">
  <form method="post" action="<?= e($aksi) ?>" class="form wide">
    <?= csrf_field() ?>
    <?php if ($dari && !empty($p['catatan'])): ?>
      <div class="note is-bad"><strong>Catatan Dosen PA:</strong> <?= nl2br(e($p['catatan'])) ?></div>
    <?php endif; ?>
    <div class="field">
      <label for="judul_kp">Judul atau topik KP</label>
      <input type="text" id="judul_kp" name="judul_kp" maxlength="200" value="<?= e($v('judul_kp')) ?>" required>
    </div>
    <div class="grid-2">
      <div class="field">
        <label for="nama_instansi">Nama instansi</label>
        <input type="text" id="nama_instansi" name="nama_instansi" maxlength="150" value="<?= e($v('nama_instansi')) ?>" required>
      </div>
      <div class="field">
        <label for="alamat_instansi">Alamat instansi</label>
        <input type="text" id="alamat_instansi" name="alamat_instansi" maxlength="255" value="<?= e($v('alamat_instansi')) ?>" required>
      </div>
    </div>
    <div class="grid-2">
      <div class="field">
        <label for="tanggal_mulai">Rencana mulai</label>
        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= e($v('tanggal_mulai')) ?>" required>
      </div>
      <div class="field">
        <label for="tanggal_selesai">Rencana selesai</label>
        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= e($v('tanggal_selesai')) ?>" required>
      </div>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= $ubah ? 'Simpan perubahan' : ($dari ? 'Kirim pengajuan ulang' : 'Kirim pengajuan') ?></button>
      <a class="btn" href="<?= e(url('pengajuan/index')) ?>">Batal</a>
    </div>
  </form>
</div>
