<header class="page-head">
    <h1>Halo, <?= e($aktor->nama) ?></h1>
    <?php if ($aktor instanceof Mahasiswa): ?>
        <p class="muted"><span class="mono"><?= e($aktor->nim) ?></span> · <?= e($aktor->programStudi) ?></p>
    <?php else: ?>
        <p class="muted">NIP <span class="mono"><?= e($aktor->nip) ?></span> · <?= e($user->labelRole()) ?></p>
    <?php endif ?>
</header>

<?php if ($aktor instanceof Mahasiswa): $nilai = $sidang?->nilai(); ?>
    <section>
        <h2>Tahapan KP Anda</h2>
        <ol class="stages">
            <li class="<?= $pengajuan?->status === 'Disetujui' ? 'done' : '' ?>">
                <div><a href="<?= e(url('pengajuan')) ?>">Pengajuan KP</a><p><?= $pengajuan ? e($pengajuan->judulKP) : 'Belum ada pengajuan.' ?></p></div>
                <?= $pengajuan ? badge($pengajuan->status) : badge('Belum mulai') ?>
            </li>
            <li class="<?= $jumlah >= Bimbingan::MINIMAL ? 'done' : '' ?>">
                <div><a href="<?= e(url('bimbingan')) ?>">Bimbingan</a><p><?= $jumlah ?> selesai, minimal <?= Bimbingan::MINIMAL ?>.</p></div>
                <?= badge($jumlah >= Bimbingan::MINIMAL ? 'Selesai' : ($pengajuan?->status === 'Disetujui' ? 'Berjalan' : 'Belum mulai')) ?>
            </li>
            <li class="<?= $sidang?->statusSidang === 'Dinilai' ? 'done' : '' ?>">
                <div><a href="<?= e(url('sidang')) ?>">Sidang KP</a><p><?= $sidang ? 'Tanggal ' . e(tgl($sidang->tanggalSidang)) : 'Belum mendaftar.' ?></p></div>
                <?= badge($sidang?->statusSidang ?? 'Belum mulai') ?>
            </li>
            <li class="<?= $nilai?->statusKelulusan === 'Lulus' ? 'done' : '' ?>">
                <div><a href="<?= e(url('nilai')) ?>">Nilai KP</a><p><?= $nilai ? 'Nilai ' . e(angka($nilai->nilai)) : 'Belum ada hasil penilaian.' ?></p></div>
                <?= badge($nilai?->statusKelulusan ?? 'Belum dinilai') ?>
            </li>
        </ol>
    </section>
<?php else: ?>
    <section class="summary">
        <?php foreach ($ringkasan as [$label, $total, $link]): ?>
            <a href="<?= e($link) ?>"><strong class="mono"><?= (int) $total ?></strong><span><?= e($label) ?></span></a>
        <?php endforeach ?>
    </section>
<?php endif ?>

<section>
    <div class="section-head">
        <h2>Notifikasi terbaru</h2>
        <?php if (Notifikasi::jumlahBaru($user->idPengguna) > 0): ?>
            <form method="post" action="<?= e(url('notifikasi.baca')) ?>"><?= csrf_field() ?><button class="btn btn-plain">Tandai sudah dibaca</button></form>
        <?php endif ?>
    </div>
    <?php if (!$notifikasi): ?>
        <p class="empty">Belum ada notifikasi.</p>
    <?php else: ?>
        <ul class="notes">
            <?php foreach ($notifikasi as $n): ?>
                <li class="<?= $n['dibaca'] ? '' : 'unread' ?>">
                    <a href="<?= e(url($n['halaman'])) ?>"><?= e($n['pesan']) ?></a>
                    <time class="mono"><?= e(date('d/m/Y H:i', strtotime($n['dibuat']))) ?></time>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</section>
