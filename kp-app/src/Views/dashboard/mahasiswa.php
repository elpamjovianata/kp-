<?php
$n = $syarat['jumlah'];
$min = $syarat['minimal'];
$stPeng = $terakhir['status'] ?? null;
$terkunciBimb = !$disetujui;
$terkunciSidang = !$syarat['ok'] && !$sidang;
$selesai = $sidang && in_array($sidang['status'], ['Lulus', 'Tidak Lulus'], true);

// Tahap yang sedang berjalan
if ($selesai) { $now = 4; }
elseif ($sidang) { $now = 3; }
elseif ($syarat['ok']) { $now = 3; }
elseif ($disetujui) { $now = 2; }
else { $now = 1; }
?>
<div class="page-head">
  <div>
    <h1>Halo, <?= e($mhs['nama']) ?></h1>
    <p><?= e($mhs['nim']) ?> · <?= e($mhs['program_studi']) ?> · Dosen PA: <?= e($mhs['nama_pa']) ?> · Pembimbing: <?= e($mhs['nama_pembimbing']) ?></p>
  </div>
</div>

<ol class="stages">
  <li class="stage<?= $now === 1 ? ' is-now' : '' ?>">
    <span class="label">Tahap 1</span>
    <h3>Pengajuan KP</h3>
    <div><?= $stPeng ? badge($stPeng) : '<span class="badge badge-info">Belum diajukan</span>' ?></div>
    <p class="meta">
      <?php if (!$terakhir): ?>Ajukan judul dan instansi KP ke Dosen PA.
      <?php elseif ($stPeng === 'Menunggu'): ?>Dosen PA sedang memeriksa pengajuan Anda.
      <?php elseif ($stPeng === 'Disetujui'): ?>Disetujui pada <?= e(tgl($terakhir['tanggal_keputusan'])) ?>.
      <?php else: ?>Perbaiki sesuai catatan, lalu ajukan ulang.<?php endif; ?>
    </p>
    <?php if (!$terakhir): ?><a class="btn btn-primary" href="<?= e(url('pengajuan/create')) ?>">Ajukan KP</a>
    <?php elseif ($stPeng === 'Ditolak'): ?><a class="btn btn-primary" href="<?= e(url('pengajuan/create', ['dari' => $terakhir['id_pengajuan']])) ?>">Ajukan ulang</a>
    <?php else: ?><a class="btn" href="<?= e(url('pengajuan/index')) ?>">Lihat pengajuan</a><?php endif; ?>
  </li>

  <li class="stage<?= $now === 2 ? ' is-now' : '' ?><?= $terkunciBimb ? ' is-locked' : '' ?>">
    <span class="label">Tahap 2</span>
    <h3>Bimbingan</h3>
    <div class="meter" aria-hidden="true"><?php for ($i = 1; $i <= $min; $i++): ?><i class="<?= $i <= $n ? 'on' : '' ?>"></i><?php endfor; ?></div>
    <div class="num"><strong><?= $n ?></strong> dari <?= $min ?> bimbingan selesai</div>
    <p class="meta"><?= $terkunciBimb ? 'Terbuka setelah pengajuan disetujui.' : ($syarat['ok'] ? 'Syarat sidang terpenuhi.' : 'Dosen pembimbing mencatat hasil tiap pertemuan.') ?></p>
    <?php if (!$terkunciBimb): ?><a class="btn" href="<?= e(url('bimbingan/index')) ?>">Buka bimbingan</a><?php endif; ?>
  </li>

  <li class="stage<?= $now === 3 ? ' is-now' : '' ?><?= $terkunciSidang ? ' is-locked' : '' ?>">
    <span class="label">Tahap 3</span>
    <h3>Sidang KP</h3>
    <div><?= $sidang ? badge($sidang['status']) : ($terkunciSidang ? '<span class="badge badge-info">Terkunci</span>' : '<span class="badge badge-ok">Siap mendaftar</span>') ?></div>
    <p class="meta">
      <?php if (!$sidang): ?><?= $terkunciSidang ? "Perlu minimal {$min} bimbingan selesai." : 'Daftarkan sidang Anda.' ?>
      <?php elseif ($sidang['tanggal_sidang']): ?>Jadwal: <?= e(tgl($sidang['tanggal_sidang'])) ?>, ruang <?= e($sidang['ruang']) ?>.
      <?php else: ?>Menunggu penjadwalan koordinator.<?php endif; ?>
    </p>
    <?php if (!$terkunciSidang): ?><a class="btn" href="<?= e(url('sidang/index')) ?>">Buka sidang</a><?php endif; ?>
  </li>

  <li class="stage<?= $now === 4 ? ' is-now' : '' ?><?= !$sidang ? ' is-locked' : '' ?>">
    <span class="label">Tahap 4</span>
    <h3>Hasil</h3>
    <?php if ($selesai && $rekap): ?>
      <div class="hasil"><?= e(angka($rekap['nilai_akhir'])) ?></div>
      <div><?= badge($sidang['status']) ?></div>
    <?php elseif ($sidang && $sidang['status'] === 'Menunggu Koordinator'): ?>
      <div><?= badge('Menunggu Koordinator') ?></div>
      <p class="meta">Koordinator sedang memproses dengan pihak yang terlibat dalam penilaian sidang Kerja Praktik Anda.</p>
    <?php else: ?>
      <p class="meta">Nilai akhir muncul setelah sidang dan rekap koordinator selesai.</p>
    <?php endif; ?>
  </li>
</ol>

<?php if ($terakhir && $stPeng === 'Ditolak' && $terakhir['catatan']): ?>
<div class="panel" style="margin-top:24px">
  <h2>Catatan Dosen PA</h2>
  <div class="note is-bad"><?= nl2br(e($terakhir['catatan'])) ?></div>
</div>
<?php endif; ?>
