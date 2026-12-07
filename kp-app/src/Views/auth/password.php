<div class="page-head"><div><h1>Ubah password</h1><p>Gunakan minimal 8 karakter.</p></div></div>
<div class="panel">
  <form method="post" action="<?= e(url('auth/password')) ?>" class="form">
    <?= csrf_field() ?>
    <div class="field"><label for="lama">Password saat ini</label><input type="password" id="lama" name="lama" autocomplete="current-password" required></div>
    <div class="field"><label for="baru">Password baru</label><input type="password" id="baru" name="baru" autocomplete="new-password" minlength="8" required></div>
    <div class="field"><label for="ulang">Ulangi password baru</label><input type="password" id="ulang" name="ulang" autocomplete="new-password" minlength="8" required></div>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan password</button></div>
  </form>
</div>
