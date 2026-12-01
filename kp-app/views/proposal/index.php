<div class="page-head"><h1>Proposal</h1></div>
<?php if (!$kp || $kp->getStatusJudul() !== 'DISETUJUI'): ?>
    <div class="panel">Proposal dapat diunggah setelah judul KP disetujui Dosen PA. <a href="<?= e(url('kp.index')) ?>">Lihat status judul</a></div>
<?php else: ?>
    <p class="muted"><?= e($kp->getJudul()) ?></p>
    <?php if ($proposal): ?>
        <dl class="facts panel">
            <dt>ID proposal</dt><dd class="mono"><?= e($proposal->getIdProposal()) ?></dd>
            <dt>Versi</dt><dd class="mono"><?= $proposal->getVersi() ?></dd>
            <dt>Tanggal unggah</dt><dd><?= e(format_date($proposal->getTanggalUpload())) ?></dd>
            <dt>Berkas</dt><dd><a href="<?= e(url('proposal.download', ['id' => $kp->getIdKP()])) ?>">Unduh PDF</a></dd>
        </dl>
    <?php endif ?>
    <?php if ($terkunci): ?>
        <p class="note">Proposal terkunci karena sidang sudah diajukan.</p>
    <?php else: ?>
        <form class="panel stack narrow" method="post" enctype="multipart/form-data" action="<?= e(url('proposal.index')) ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="file"><?= $proposal ? 'Unggah versi baru' : 'File proposal' ?></label>
                <input id="file" type="file" name="file_proposal" accept="application/pdf,.pdf" required>
                <p class="help">PDF, maksimal <?= (int) (config('upload_max_bytes') / 1048576) ?> MB.<?= $proposal ? ' File lama digantikan.' : '' ?></p>
                <?= field_error($errors, 'file_proposal') ?>
            </div>
            <div><button class="btn btn-primary">Unggah proposal</button></div>
        </form>
        <?php if ($proposal): ?>
            <details class="confirm">
                <summary>Hapus proposal</summary>
                <form method="post" action="<?= e(url('proposal.delete')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= e($kp->getIdKP()) ?>">
                    <p>File proposal akan dihapus permanen.</p>
                    <button class="btn btn-danger">Ya, hapus</button>
                </form>
            </details>
        <?php endif ?>
    <?php endif ?>
<?php endif ?>
