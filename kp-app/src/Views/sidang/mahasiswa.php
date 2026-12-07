<?php $selesai = $sidang && in_array($sidang['status'], ['Lulus', 'Tidak Lulus'], true); ?>
<div class="page-head">
  <div>
    <h1>Sidang KP</h1>
    <p>Daftar setelah minimal <?= (int)$syarat['minimal'] ?> bimbingan selesai. Dosen PA, pembimbing, dan penguji masing-masing memberi nilai, lalu koordinator merekap.</p>
  </div>
</div>

<div class="stack">
<?php if (!$sidang): ?>
  <section class="panel">
    <h2>Syarat sidang</h2>
    <div class="meter" aria-hidden="true"><?php for ($i = 1; $i <= $syarat['minimal']; $i++): ?><i class="<?= $i <= $syarat['jumlah'] ? 'on' : '' ?>"></i><?php endfor; ?></div>
    <p><strong class="num"><?= (int)$syarat['jumlah'] ?> dari <?= (int)$syarat['minimal'] ?></strong> bimbingan selesai.
      <?= $syarat['ok'] ? 'Syarat terpenuhi.' : 'Lanjutkan bimbingan sampai syarat terpenuhi.' ?></p>
    <?php if ($syarat['ok']): ?>
      <?= aksi_post('sidang/daftar', [], 'Daftar sidang KP', 'btn btn-primary', 'Daftarkan sidang KP sekarang?') ?>
    <?php else: ?>
      <a class="btn" href="<?= e(url('bimbingan/index')) ?>">Buka bimbingan</a>
    <?php endif; ?>
  </section>
<?php else: ?>
  <section class="panel">
    <h2>Status sidang</h2>
    <dl class="kv">
      <dt>Status</dt><dd><?= badge($sidang['status']) ?></dd>
      <dt>Didaftarkan</dt><dd><?= e(tgl_waktu($sidang['tanggal_pengajuan'])) ?></dd>
      <dt>Jadwal</dt><dd><?= $sidang['tanggal_sidang'] ? e(tgl($sidang['tanggal_sidang'])) . ', ruang ' . e($sidang['ruang']) : 'Menunggu penjadwalan koordinator' ?></dd>
      <dt>Dosen penguji</dt><dd><?= e($sidang['nama_penguji'] ?? '-') ?></dd>
    </dl>
    <?php if ($sidang['status'] === 'Menunggu Koordinator'): ?>
      <div class="note is-info" style="margin-top:16px">Koordinator sedang memproses dengan pihak yang terlibat dalam penilaian sidang Kerja Praktik Anda.</div>
    <?php endif; ?>
  </section>

  <?php if ($selesai && $rekap): ?>
  <section class="panel">
    <h2>Hasil KP</h2>
    <div style="display:flex;flex-wrap:wrap;gap:16px 40px;align-items:baseline;margin-bottom:16px">
      <div class="hasil"><?= e(angka($rekap['nilai_akhir'])) ?></div>
      <div><?= badge($sidang['status']) ?></div>
    </div>
    <div class="nilai-grid">
      <?php foreach (['PA' => 'Dosen PA', 'Pembimbing' => 'Dosen pembimbing', 'Penguji' => 'Dosen penguji'] as $k => $l): ?>
        <div class="nilai-box"><div class="role"><?= e($l) ?></div><b><?= isset($nilai[$k]) ? e(angka($nilai[$k]['nilai'])) : '-' ?></b></div>
      <?php endforeach; ?>
      <div class="nilai-box"><div class="role">Praktik lapangan</div><b><?= e(angka($rekap['nilai_praktik_lapangan'])) ?></b></div>
    </div>
    <p class="muted" style="margin:12px 0 0">Lulus jika nilai akhir lebih dari <?= (int)config('nilai_lulus_di_atas') ?>.</p>
  </section>
  <?php endif; ?>
<?php endif; ?>
</div>
