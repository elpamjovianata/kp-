<?php if ($pager !== null && $pager->total > 0): ?>
<nav class="pager" aria-label="Halaman">
    <span><?= $pager->total ?> data · halaman <?= $pager->page ?> dari <?= $pager->pages ?></span>
    <span class="pager-links">
        <?php $base = array_filter($_GET, 'is_string'); unset($base['r'], $base['page']); $r = query('r') ?: 'dashboard'; ?>
        <?php if ($pager->page > 1): ?><a class="btn" href="<?= e(url($r, $base + ['page' => $pager->page - 1])) ?>">Sebelumnya</a><?php endif ?>
        <?php if ($pager->page < $pager->pages): ?><a class="btn" href="<?= e(url($r, $base + ['page' => $pager->page + 1])) ?>">Berikutnya</a><?php endif ?>
    </span>
</nav>
<?php endif ?>
