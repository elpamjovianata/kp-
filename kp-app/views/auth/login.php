<h1><?= e(config('app_name')) ?></h1>
<p class="muted">Masuk dengan akun yang diberikan program studi.</p>
<?php require BASE_PATH . '/views/partials/flash.php' ?>
<form class="panel stack" method="post" action="<?= e(url('login')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="field">
        <label for="email">Username (email)</label>
        <input id="email" name="email" type="email" autocomplete="username" value="<?= e($old['email'] ?? '') ?>" required autofocus>
        <?= field_error($errors, 'email') ?>
    </div>
    <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <?= field_error($errors, 'password') ?>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Masuk</button>
</form>
