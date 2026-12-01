<header class="page-head head-row">
    <div><h1>Nilai KP</h1><p class="muted">Seluruh hasil sidang mahasiswa.</p></div>
    <a class="btn btn-primary" href="<?= e(url('rekap')) ?>">Rekap nilai</a>
</header>
<?php if ($belum > 0): ?>
    <div class="alert alert-info"><?= $belum ?> nilai belum masuk. <a href="<?= e(url('nilai', ['filter' => 'belum'])) ?>">Lihat yang belum lengkap</a></div>
<?php endif ?>
<form class="filters" method="get" action="index.php" role="search">
    <input type="hidden" name="page" value="nilai">
    <div><label for="q">Cari NIM atau nama</label><input id="q" name="q" maxlength="100" value="<?= e($cari) ?>"></div>
    <div><label for="filter">Status</label>
        <select id="filter" name="filter">
            <?php foreach (['semua' => 'Semua', 'belum' => 'Belum dinilai', 'lulus' => 'Lulus', 'tidak_lulus' => 'Tidak lulus'] as $k => $label): ?>
                <option value="<?= $k ?>"<?= $filter === $k ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <button class="btn">Terapkan</button>
    <?php if ($cari !== '' || $filter !== 'semua'): ?><a class="btn btn-plain" href="<?= e(url('nilai')) ?>">Reset</a><?php endif ?>
</form>
<?php if (!$hasil['rows']): ?>
    <p class="empty">Tidak ada data yang cocok.</p>
<?php else: $baris = $hasil['rows']; require APP_PATH . '/views/layouts/tabel_nilai.php'; ?>
    <nav class="pager" aria-label="Halaman">
        <span><?= $hasil['total'] ?> data · halaman <?= $hasil['halaman'] ?> dari <?= $hasil['jumlahHalaman'] ?></span>
        <span>
            <?php if ($hasil['halaman'] > 1): ?><a class="btn btn-small" href="<?= e(url('nilai', ['q' => $cari, 'filter' => $filter, 'hal' => $hasil['halaman'] - 1])) ?>">Sebelumnya</a><?php endif ?>
            <?php if ($hasil['halaman'] < $hasil['jumlahHalaman']): ?><a class="btn btn-small" href="<?= e(url('nilai', ['q' => $cari, 'filter' => $filter, 'hal' => $hasil['halaman'] + 1])) ?>">Berikutnya</a><?php endif ?>
        </span>
    </nav>
<?php endif ?>
