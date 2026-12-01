<section class="login">
    <p class="code"><?= (int) $code ?></p>
    <h1>Permintaan tidak dapat diproses</h1>
    <p><?= e($message) ?></p>
    <p><a class="btn" href="<?= e(url($user ? 'dashboard' : 'login')) ?>"><?= $user ? 'Kembali ke beranda' : 'Ke halaman masuk' ?></a></p>
</section>
