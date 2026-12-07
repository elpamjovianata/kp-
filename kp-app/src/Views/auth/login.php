<h1><?= e(config('app_name')) ?></h1>
<p class="muted">Masuk untuk mengajukan, membimbing, dan menilai Kerja Praktik.</p>
<div class="panel">
  <form method="post" action="<?= e(url('auth/login')) ?>" class="form" autocomplete="on">
    <?= csrf_field() ?>
    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= e(old('username')) ?>" autocomplete="username" required autofocus>
      <span class="hint">NIM untuk mahasiswa, NIP untuk dosen.</span>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Masuk</button></div>
  </form>
</div>
