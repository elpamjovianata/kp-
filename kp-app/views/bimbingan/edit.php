<div class="page-head"><h1>Ubah bimbingan</h1></div>
<?php if ($bimbingan->getCatatanRevisi()): ?><p class="note pre">Catatan pembimbing: <?= e($bimbingan->getCatatanRevisi()) ?></p><?php endif ?>
<form class="panel stack narrow" method="post" action="<?= e(url('bimbingan.edit', ['id' => $bimbingan->getIdBimbingan()])) ?>">
    <?php require BASE_PATH . '/views/bimbingan/fields.php' ?>
    <div class="row"><button class="btn btn-primary">Simpan perubahan</button><a href="<?= e(url('bimbingan.index')) ?>">Kembali</a></div>
</form>
