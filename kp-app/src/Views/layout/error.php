<div class="page-head">
  <div>
    <h1>Galat <?= (int)$code ?></h1>
    <p><?= e($msg ?: 'Terjadi masalah.') ?></p>
  </div>
</div>
<a class="btn" href="<?= e(url('')) ?>">Kembali ke beranda</a>
