<?php
$ubah = $mode === 'ubah';
$v = fn($k) => old($k, $m[$k] ?? '');
$aksi = $ubah ? url('mahasiswa/update', ['nim' => $m['nim']]) : url('mahasiswa/store');
$opsi = function (string $nama, string $label) use ($dosen, $v) {
    $pilih = $v($nama);
    echo '<div class="field"><label for="' . e($nama) . '">' . e($label) . '</label><select id="' . e($nama) . '" name="' . e($nama) . '" required><option value="">Pilih dosen</option>';
    foreach ($dosen as $d) {
        echo '<option value="' . e($d['nip']) . '"' . ($pilih === $d['nip'] ? ' selected' : '') . '>' . e($d['nama']) . ' (' . e($d['nip']) . ')</option>';
    }
    echo '</select></div>';
};
?>
<div class="page-head">
  <div>
    <h1><?= e($title) ?></h1>
    <?php if (!$ubah): ?><p>Akun login dibuat otomatis: username dan password awal sama dengan NIM.</p><?php endif; ?>
  </div>
</div>
<div class="panel">
  <form method="post" action="<?= e($aksi) ?>" class="form wide">
    <?= csrf_field() ?>
    <div class="grid-2">
      <div class="field">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" maxlength="15" value="<?= e($v('nim')) ?>" <?= $ubah ? 'readonly' : 'required' ?>>
      </div>
      <div class="field">
        <label for="nama">Nama lengkap</label>
        <input type="text" id="nama" name="nama" maxlength="100" value="<?= e($v('nama')) ?>" required>
      </div>
    </div>
    <div class="grid-2">
      <div class="field">
        <label for="program_studi">Program studi</label>
        <input type="text" id="program_studi" name="program_studi" maxlength="50" value="<?= e($v('program_studi')) ?>" required>
      </div>
      <div class="field">
        <label for="angkatan">Angkatan</label>
        <input type="text" id="angkatan" name="angkatan" inputmode="numeric" maxlength="4" pattern="\d{4}" value="<?= e($v('angkatan')) ?>" required>
      </div>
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
    <div class="grid-2">
      <?php $opsi('nip_pembimbing', 'Dosen pembimbing'); $opsi('nip_pa', 'Dosen PA'); ?>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= $ubah ? 'Simpan perubahan' : 'Daftarkan mahasiswa' ?></button>
      <a class="btn" href="<?= e(url('mahasiswa/index')) ?>">Batal</a>
    </div>
  </form>
</div>
