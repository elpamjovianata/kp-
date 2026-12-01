<?php
$menu = [['dashboard', 'Beranda']];
$menu = array_merge($menu, match ($user->getRole()) {
    'mahasiswa' => [['kp.index', 'Judul KP'], ['proposal.index', 'Proposal'], ['bimbingan.index', 'Bimbingan'], ['sidang.index', 'Sidang'], ['nilai.mine', 'Nilai']],
    'dosen_pa' => [['kp.index', 'Pengajuan Judul']],
    'dosen_pembimbing' => [['kp.index', 'Mahasiswa Bimbingan'], ['bimbingan.index', 'Bimbingan']],
    'dosen_penguji' => [['sidang.index', 'Sidang Diuji']],
    'koordinator' => [['sidang.index', 'Sidang'], ['kp.index', 'Data KP'], ['laporan.index', 'Laporan Rekap']],
});
$active = explode('.', query('r') ?: 'dashboard')[0];
$active = $active === 'nilai' && $user->getRole() !== 'mahasiswa' ? 'sidang' : $active;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? '') ?> · <?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<a class="skip" href="#konten">Lompat ke konten</a>
<header class="topbar">
    <div class="wrap topbar-row">
        <a class="brand" href="<?= e(url('dashboard')) ?>"><?= e(config('app_name')) ?></a>
        <div class="who">
            <span><strong><?= e($user->getNama()) ?></strong><small><?= e($user->getLabelRole()) ?></small></span>
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= csrf_field() ?>
                <button class="btn btn-quiet" type="submit">Keluar</button>
            </form>
        </div>
    </div>
    <nav class="wrap nav" aria-label="Menu utama">
        <?php foreach ($menu as [$route, $label]): ?>
            <a href="<?= e(url($route)) ?>"<?= explode('.', $route)[0] === $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach ?>
    </nav>
</header>
<main class="wrap" id="konten">
    <?php require BASE_PATH . '/views/partials/flash.php' ?>
    <?= $content ?>
</main>
</body>
</html>
