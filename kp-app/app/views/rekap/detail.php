<header class="page-head">
    <a class="back" href="<?= e(url('rekap')) ?>">Kembali ke rekap</a>
    <h1>Rekap <span class="mono">RK-<?= str_pad((string) $rekap->idRekap, 4, '0', STR_PAD_LEFT) ?></span></h1>
    <p class="muted"><?= e(tgl($rekap->tanggalRekap)) ?> · <?= e($rekap->namaKoordinator) ?></p>
</header>
<?php require APP_PATH . '/views/layouts/ringkasan.php'; $baris = $rekap->anggota(); require APP_PATH . '/views/layouts/tabel_nilai.php'; ?>
<form class="danger-zone" method="post" action="<?= e(url('rekap.hapus')) ?>" data-confirm="Hapus rekap ini? Nilai tetap tersimpan dan terbuka untuk diperbaiki.">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $rekap->idRekap ?>">
    <button class="btn btn-danger">Hapus rekap</button>
</form>
