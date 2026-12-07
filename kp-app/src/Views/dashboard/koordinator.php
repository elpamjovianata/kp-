<div class="page-head">
  <div>
    <h1>Halo, <?= e($user['nama']) ?></h1>
    <p>Pantau sidang yang menunggu jadwal, nilai, dan rekap.</p>
  </div>
  <div class="actions">
    <a class="btn btn-primary" href="<?= e(url('rekap/index')) ?>">Buka nilai KP</a>
  </div>
</div>

<div class="tally" style="margin-bottom:24px">
  <div><b><?= (int)$jumlahMhs ?></b><span>Mahasiswa terdaftar</span></div>
  <div><b><?= (int)$status['Diajukan'] ?></b><span>Menunggu jadwal atau mulai</span></div>
  <div><b><?= (int)$status['Berlangsung'] ?></b><span>Sidang berlangsung</span></div>
  <div><b><?= (int)$status['Menunggu Koordinator'] ?></b><span>Siap direkap</span></div>
  <div><b><?= (int)$lulus['Lulus'] ?> / <?= (int)$lulus['Tidak Lulus'] ?></b><span>Lulus / tidak lulus</span></div>
</div>

<section class="panel flush">
  <div class="panel-head"><h2>Perlu tindakan</h2><a href="<?= e(url('sidang/index')) ?>">Semua sidang</a></div>
  <?php if (!$perlu): ?>
    <div class="empty"><strong>Semua sidang sudah tertangani</strong>Pendaftaran sidang baru akan muncul di sini.</div>
  <?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr><th>Mahasiswa</th><th>Status</th><th>Nilai masuk</th><th>Jadwal</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($perlu as $s): ?>
      <tr>
        <td><?= e($s['nama_mahasiswa']) ?><br><small class="num"><?= e($s['nim']) ?></small></td>
        <td><?= badge($s['status']) ?></td>
        <td class="num"><?= (int)$s['jumlah_nilai'] ?> dari 3</td>
        <td><?= $s['tanggal_sidang'] ? e(tgl($s['tanggal_sidang'])) . '<br><small>' . e($s['ruang']) . '</small>' : '<small>Belum dijadwalkan</small>' ?></td>
        <td class="r">
          <?php if ($s['status'] === 'Diajukan' && !$s['tanggal_sidang']): ?>
            <a class="btn btn-primary" href="<?= e(url('sidang/jadwal', ['id' => $s['id_sidang']])) ?>">Jadwalkan</a>
          <?php elseif ($s['status'] === 'Menunggu Koordinator'): ?>
            <a class="btn btn-primary" href="<?= e(url('rekap/proses', ['id' => $s['id_sidang']])) ?>">Rekap</a>
          <?php else: ?>
            <a class="btn" href="<?= e(url('sidang/index')) ?>">Kelola</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
