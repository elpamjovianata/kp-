<nav class="tabs" aria-label="Filter status">
    <?php foreach ($pilihan as $nilaiTab => $label): ?>
        <a href="<?= e(url($halamanTab, ['status' => $nilaiTab])) ?>"<?= $status === $nilaiTab ? ' aria-current="true"' : '' ?>><?= e($label) ?></a>
    <?php endforeach ?>
</nav>
