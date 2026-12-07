<?php $role = $user['role']; ?>
<div class="page-head">
  <div>
    <h1>Pengajuan KP</h1>
    <p><?= $role === 'mahasiswa' ? 'Ajukan judul dan instansi KP. Dosen PA memeriksa dan memberi ACC.' : ($role === 'dosen' ? 'Pengajuan dari mahasiswa yang Anda dampingi sebagai Dosen PA.' : 'Seluruh pengajuan KP mahasiswa.') ?></p>
  </div>
  <?php if ($role === 'mahasiswa' && !$aktif): ?>
    <div class="actions"><a class="btn btn-primary" href="<?= e(url('pengajuan/create')) ?>">Ajukan KP</a></div>
  <?php endif; ?>
</div>

<?php if ($role !== 'mahasiswa'): ?>
<nav class="filters" aria-label="Filter status">
  <?php foreach (['' => 'Semua', 'Menunggu' => 'Menunggu', 'Disetujui' => 'Disetujui', 'Ditolak' => 'Ditolak'] as $k => $l): ?>
    <a href="<?= e(url('pengajuan/index', $k ? ['status' => $k] : [])) ?>" aria-current="<?= $filter === $k ? 'true' : 'false' ?>"><?= e($l) ?></a>
  <?php endforeach; ?>
</nav>
<?php endif; ?>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Belum ada pengajuan</strong><?= $role === 'mahasiswa' ? 'Mulai dengan menekan Ajukan KP.' : 'Pengajuan akan muncul di sini.' ?></div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr>
      <?php if ($role !== 'mahasiswa'): ?><th>Mahasiswa</th><?php endif; ?>
      <th>Judul dan instansi</th><th>Periode</th><th>Status</th><th>Diajukan</th><th></th>
    </tr></thead>
    <tbody>
    <?php foreach ($daftar as $p): ?>
      <tr>
        <?php if ($role !== 'mahasiswa'): ?><td><?= e($p['nama_mahasiswa']) ?><br><small class="num"><?= e($p['nim']) ?></small></td><?php endif; ?>
        <td><strong><?= e($p['judul_kp']) ?></strong><br><small><?= e($p['nama_instansi']) ?></small></td>
        <td class="num"><?= e(tgl($p['tanggal_mulai'])) ?><br><small>s.d. <?= e(tgl($p['tanggal_selesai'])) ?></small></td>
        <td><?= badge($p['status']) ?></td>
        <td class="num"><?= e(tgl($p['tanggal_pengajuan'])) ?></td>
        <td class="r"><div class="row-actions">
          <a class="btn btn-quiet" href="<?= e(url('pengajuan/show', ['id' => $p['id_pengajuan']])) ?>"><?= $role === 'dosen' && $p['status'] === 'Menunggu' ? 'Periksa' : 'Detail' ?></a>
          <?php if ($role === 'mahasiswa'): ?>
            <?php if ($p['status'] === 'Menunggu'): ?>
              <a class="btn btn-quiet" href="<?= e(url('pengajuan/edit', ['id' => $p['id_pengajuan']])) ?>">Ubah</a>
            <?php elseif ($p['status'] === 'Ditolak' && !$aktif): ?>
              <a class="btn btn-quiet" href="<?= e(url('pengajuan/create', ['dari' => $p['id_pengajuan']])) ?>">Ajukan ulang</a>
            <?php endif; ?>
            <?php if ($p['status'] !== 'Disetujui'): ?>
              <?= aksi_post('pengajuan/hapus', ['id' => $p['id_pengajuan']], 'Hapus', 'btn btn-quiet', 'Hapus pengajuan ini?') ?>
            <?php endif; ?>
          <?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
