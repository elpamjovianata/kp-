<section class="login">
    <p class="brand">Kerja Praktik<span>Sistem informasi KP</span></p>
    <h1>Masuk</h1>
    <p class="muted">Gunakan akun sesuai peran Anda.</p>
    <?php foreach (Session::takeFlash() as [$type, $message]): ?>
        <div class="alert alert-<?= e($type) ?>" role="alert"><?= e($message) ?></div>
    <?php endforeach ?>
    <?php if (isset($_GET['keluar']) && !$error): ?>
        <div class="alert alert-success" role="status">Anda sudah keluar.</div>
    <?php endif ?>
    <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif ?>
    <form method="post" action="<?= e(url('login.proses')) ?>">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" value="<?= e($username) ?>" maxlength="50" autocomplete="username" required<?= $username === '' ? ' autofocus' : '' ?>>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required<?= $username !== '' ? ' autofocus' : '' ?>>
        <button class="btn btn-primary btn-block">Masuk</button>
    </form>
</section>
