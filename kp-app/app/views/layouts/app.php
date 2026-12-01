<?php
$menu = ['dashboard' => 'Beranda'];
$menu += match ($user->role) {
    'mahasiswa'        => ['pengajuan' => 'Pengajuan KP', 'bimbingan' => 'Bimbingan', 'sidang' => 'Sidang KP', 'nilai' => 'Nilai KP'],
    'dosen_pa'         => ['pengajuan' => 'Pengajuan KP'],
    'dosen_pembimbing' => ['bimbingan' => 'Bimbingan'],
    'dosen_penguji'    => ['sidang' => 'Sidang & Nilai KP'],
    'koordinator'      => ['nilai' => 'Nilai KP', 'rekap' => 'Rekap Nilai'],
};
$aktif = explode('.', is_string($_GET['page'] ?? null) ? $_GET['page'] : 'dashboard')[0];
$baru = Notifikasi::jumlahBaru($user->idPengguna);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Kerja Praktik</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body class="shell">
<a class="skip" href="#isi">Lewati ke isi</a>
<header class="side">
    <p class="brand">Kerja Praktik<span>Sistem informasi KP</span></p>
    <nav aria-label="Menu utama">
        <?php foreach ($menu as $page => $label): ?>
            <a href="<?= e(url($page)) ?>"<?= $aktif === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?><?php if ($page === 'dashboard' && $baru > 0): ?> <span class="count" title="Notifikasi baru"><?= $baru ?></span><?php endif ?></a>
        <?php endforeach ?>
    </nav>
    <div class="account">
        <p><strong><?= e($user->aktor()->nama) ?></strong><span><?= e($user->labelRole()) ?></span></p>
        <form method="post" action="<?= e(url('logout')) ?>">
            <?= csrf_field() ?>
            <button class="btn btn-plain">Keluar</button>
        </form>
    </div>
</header>
<main id="isi">
    <?php foreach (Session::takeFlash() as [$type, $message]): ?>
        <div class="alert alert-<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>"><?= e($message) ?></div>
    <?php endforeach ?>
    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">Data belum disimpan. Periksa kembali isian yang ditandai.</div>
    <?php endif ?>
    <?= $content ?>
</main>
</body>
</html>
