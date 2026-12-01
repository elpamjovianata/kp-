<div class="page-head">
    <div>
        <h1><?= e($kp->getJudul()) ?></h1>
        <p class="muted"><span class="mono"><?= e($kp->getIdKP()) ?></span> · <?= badge($kp->getStatusJudul()) ?></p>
    </div>
    <?php if ($user->getRole() === 'mahasiswa' && $kp->getStatusJudul() === 'MENUNGGU'): ?>
        <a class="btn" href="<?= e(url('kp.edit', ['id' => $kp->getIdKP()])) ?>">Ubah</a>
    <?php endif ?>
</div>
<dl class="facts panel">
    <dt>Mahasiswa</dt><dd><?= e($kp->getNamaMahasiswa()) ?> <span class="mono">(<?= e($kp->getNim()) ?>)</span>, <?= e($kp->getProdi()) ?></dd>
    <dt>Instansi</dt><dd><?= e($kp->getInstansi()) ?></dd>
    <dt>Tanggal pengajuan</dt><dd><?= e(format_date($kp->getTanggalPengajuan())) ?></dd>
    <dt>Dosen PA</dt><dd><?= e($kp->getNamaDosenPA()) ?></dd>
    <dt>Dosen pembimbing</dt><dd><?= e($kp->getNamaDosenPembimbing()) ?></dd>
    <?php if ($kp->getCatatanJudul() !== null): ?><dt>Catatan Dosen PA</dt><dd class="pre"><?= e($kp->getCatatanJudul()) ?></dd><?php endif ?>
    <dt>Bimbingan ACC</dt><dd><?= $kp->getJumlahBimbinganAcc() ?> kali <?= badge($kp->getStatusBimbinganValid() ? 'VALID' : 'BELUM') ?></dd>
    <dt>Proposal</dt><dd><?php if ($proposal): ?><a href="<?= e(url('proposal.download', ['id' => $kp->getIdKP()])) ?>">Unduh PDF versi <?= $proposal->getVersi() ?></a><?php else: ?>Belum diunggah<?php endif ?></dd>
    <dt>Sidang</dt><dd><?= badge($sidang?->getStatusSidang() ?? 'BELUM') ?><?php if ($sidang && $user->getRole() !== 'dosen_pa' && $user->getRole() !== 'dosen_pembimbing'): ?> <a href="<?= e(url('sidang.show', ['id' => $sidang->getIdSidang()])) ?>">Lihat sidang</a><?php endif ?></dd>
</dl>

<?php if ($user->getRole() === 'dosen_pa' && $kp->getStatusJudul() === 'MENUNGGU'): ?>
    <h2>Keputusan judul</h2>
    <form class="panel stack narrow" method="post" action="<?= e(url('kp.decide')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e($kp->getIdKP()) ?>">
        <div class="field">
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3" maxlength="1000"><?= e($old['catatan'] ?? '') ?></textarea>
            <p class="help">Wajib diisi (minimal 5 karakter) bila judul ditolak. Tidak disimpan bila disetujui.</p>
            <?= field_error($errors, 'catatan') ?>
        </div>
        <div class="row">
            <button class="btn btn-primary" name="keputusan" value="acc">ACC judul</button>
            <button class="btn btn-danger" name="keputusan" value="tolak">Tolak judul</button>
        </div>
    </form>
<?php endif ?>

<?php if ($user->getRole() === 'mahasiswa' && $kp->getStatusJudul() === 'MENUNGGU'): ?>
    <details class="confirm">
        <summary>Batalkan pengajuan</summary>
        <form method="post" action="<?= e(url('kp.delete')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($kp->getIdKP()) ?>">
            <p>Pengajuan akan dihapus permanen.</p>
            <button class="btn btn-danger">Ya, batalkan</button>
        </form>
    </details>
<?php endif ?>
