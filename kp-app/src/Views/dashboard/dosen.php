<div class="page-head">
  <div>
    <h1>Halo, <?= e($user['nama']) ?></h1>
    <p>Peran Anda: <?= (int)$peran['PA'] ?> mahasiswa sebagai Dosen PA, <?= (int)$peran['Pembimbing'] ?> sebagai pembimbing, <?= (int)$peran['Penguji'] ?> sidang sebagai penguji.</p>
  </div>
</div>

<div class="tally" style="margin-bottom:24px">
  <div><b><?= count($menunggu) ?></b><span>Pengajuan menunggu ACC</span></div>
  <div><b><?= (int)$bimb['diajukan'] ?></b><span>Bimbingan menunggu konfirmasi</span></div>
  <div><b><?= (int)$bimb['dikonfirmasi'] ?></b><span>Bimbingan belum dicatat hasilnya</span></div>
  <div><b><?= count($perluNilai) ?></b><span>Nilai sidang belum diinput</span></div>
</div>

<div class="stack">
  <section class="panel flush">
    <div class="panel-head"><h2>Pengajuan KP untuk diperiksa</h2><a href="<?= e(url('pengajuan/index')) ?>">Semua pengajuan</a></div>
    <?php if (!$menunggu): ?>
      <div class="empty"><strong>Tidak ada pengajuan menunggu</strong>Pengajuan baru dari mahasiswa bimbingan PA Anda muncul di sini.</div>
    <?php else: ?>
    <div class="table-wrap"><table class="data">
      <thead><tr><th>Mahasiswa</th><th>Judul KP</th><th>Diajukan</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($menunggu as $p): ?>
        <tr>
          <td><?= e($p['nama_mahasiswa']) ?><br><small class="num"><?= e($p['nim']) ?></small></td>
          <td><?= e($p['judul_kp']) ?><br><small><?= e($p['nama_instansi']) ?></small></td>
          <td class="num"><?= e(tgl($p['tanggal_pengajuan'])) ?></td>
          <td class="r"><a class="btn btn-primary" href="<?= e(url('pengajuan/show', ['id' => $p['id_pengajuan']])) ?>">Periksa</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>

  <section class="panel flush">
    <div class="panel-head"><h2>Bimbingan yang perlu tindakan</h2><a href="<?= e(url('bimbingan/index')) ?>">Semua bimbingan</a></div>
    <?php if (!$bimbinganPerlu): ?>
      <div class="empty"><strong>Tidak ada bimbingan tertunda</strong>Permintaan bimbingan dari mahasiswa bimbingan Anda muncul di sini.</div>
    <?php else: ?>
    <div class="table-wrap"><table class="data">
      <thead><tr><th>Mahasiswa</th><th>Tanggal</th><th>Topik</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($bimbinganPerlu as $b): ?>
        <tr>
          <td><?= e($b['nama_mahasiswa']) ?><br><small class="num"><?= e($b['nim']) ?></small></td>
          <td class="num"><?= e(tgl($b['tanggal_bimbingan'])) ?></td>
          <td><?= e($b['topik']) ?></td>
          <td><?= badge($b['status']) ?></td>
          <td class="r"><a class="btn" href="<?= e(url('bimbingan/index')) ?>">Tindak lanjut</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>

  <?php if ($perluNilai): ?>
  <section class="panel flush">
    <div class="panel-head"><h2>Sidang berlangsung: input nilai</h2></div>
    <div class="table-wrap"><table class="data">
      <thead><tr><th>Mahasiswa</th><th>Peran Anda</th><th>Ruang</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($perluNilai as $s): ?>
        <tr>
          <td><?= e($s['nama_mahasiswa']) ?><br><small class="num"><?= e($s['nim']) ?></small></td>
          <td><span class="tag"><?= e($s['peran']) ?></span></td>
          <td><?= e($s['ruang']) ?></td>
          <td class="r"><a class="btn btn-primary" href="<?= e(url('sidang/nilai', ['id' => $s['id_sidang']])) ?>">Input nilai</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>
  <?php endif; ?>
</div>
