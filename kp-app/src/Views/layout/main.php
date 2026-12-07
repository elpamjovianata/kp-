<?php
use App\Models\Notifikasi;

$role = $user['role'];
$ctrl = explode('/', $_GET['r'] ?? 'dashboard/index')[0];
$unread = Notifikasi::belumDibaca((int)$user['id_pengguna']);

$menu = [
    'mahasiswa' => [
        ['dashboard', 'Beranda', 'dashboard/index'],
        ['pengajuan', 'Pengajuan KP', 'pengajuan/index'],
        ['bimbingan', 'Bimbingan', 'bimbingan/index'],
        ['sidang', 'Sidang KP', 'sidang/index'],
    ],
    'dosen' => [
        ['dashboard', 'Beranda', 'dashboard/index'],
        ['pengajuan', 'Pengajuan mahasiswa', 'pengajuan/index'],
        ['bimbingan', 'Bimbingan', 'bimbingan/index'],
        ['sidang', 'Sidang dan nilai', 'sidang/index'],
    ],
    'koordinator' => [
        ['dashboard', 'Beranda', 'dashboard/index'],
        ['rekap', 'Nilai KP', 'rekap/index'],
        ['sidang', 'Sidang', 'sidang/index'],
        ['pengajuan', 'Pengajuan', 'pengajuan/index'],
        ['bimbingan', 'Bimbingan', 'bimbingan/index'],
        ['mahasiswa', 'Data mahasiswa', 'mahasiswa/index'],
        ['dosen', 'Data dosen', 'dosen/index'],
    ],
][$role];
$labelRole = ['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'koordinator' => 'Koordinator'][$role];
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · <?= e(config('app_name')) ?></title>
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
</head>
<body>
<div class="shell">
  <aside class="side">
    <div class="brand"><?= e(config('app_name')) ?><small><?= e($labelRole) ?></small></div>
    <nav class="nav" aria-label="Menu utama">
      <?php foreach ($menu as [$key, $label, $rute]): ?>
        <a href="<?= e(url($rute)) ?>"<?= $ctrl === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('notifikasi/index')) ?>"<?= $ctrl === 'notifikasi' ? ' aria-current="page"' : '' ?>>
        Notifikasi<?php if ($unread > 0): ?><span class="count" aria-label="<?= $unread ?> belum dibaca"><?= $unread ?></span><?php endif; ?>
      </a>
    </nav>
    <div class="who">
      <strong><?= e($user['nama']) ?></strong>
      <span class="muted"><?= e($user['username']) ?></span>
      <div class="links">
        <a href="<?= e(url('auth/password')) ?>">Ubah password</a>
        <?= aksi_post('auth/logout', [], 'Keluar', 'btn btn-quiet') ?>
      </div>
    </div>
  </aside>
  <main class="main">
    <?php foreach (flashes() as $f): ?>
      <div class="flash flash-<?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>
</div>
</body>
</html>
