<div class="page-head">
    <div>
        <h1>Beranda</h1>
        <p class="muted"><?= e($user->getLabelRole()) ?> ·
            <span class="mono"><?= $user instanceof App\Models\Dosen ? 'NIDN ' . e($user->getNidn()) : 'NIP ' . e($user->getNip()) ?></span>
            <?php if ($user instanceof App\Models\Dosen): ?> · <?= e($user->getBidangKeahlian()) ?><?php endif ?></p>
    </div>
</div>
<ul class="steps">
    <?php foreach ($tugas as [$label, $jumlah, $route, $params]): ?>
        <li>
            <div><strong><?= e($label) ?></strong></div>
            <span class="count mono"><?= $jumlah ?></span>
            <a href="<?= e(url($route, $params)) ?>">Buka</a>
        </li>
    <?php endforeach ?>
</ul>
