<?php $role = $user['role']; ?>
<div class="page-head">
  <div>
    <h1>Bimbingan</h1>
    <p><?php if ($role === 'mahasiswa'): ?>Minimal <?= (int)$min ?> bimbingan selesai sebelum mendaftar sidang.<?php elseif ($role === 'dosen'): ?>Konfirmasi permintaan, lalu catat hasil dan evaluasi setiap bimbingan.<?php else: ?>Riwayat bimbingan seluruh mahasiswa.<?php endif; ?></p>
  </div>
  <?php if ($role === 'mahasiswa' && $disetujui): ?>
    <div class="actions"><a class="btn btn-primary" href="<?= e(url('bimbingan/create')) ?>">Ajukan bimbingan</a></div>
  <?php endif; ?>
</div>

<?php if ($role === 'mahasiswa'): ?>
  <?php if (!$disetujui): ?>
    <div class="note is-info">Bimbingan terbuka setelah pengajuan KP disetujui Dosen PA. <a href="<?= e(url('pengajuan/index')) ?>">Lihat pengajuan</a>.</div>
  <?php else: ?>
    <div class="panel" style="margin-bottom:24px">
      <div class="meter" aria-hidden="true"><?php for ($i = 1; $i <= $min; $i++): ?><i class="<?= $i <= $jumlah ? 'on' : '' ?>"></i><?php endfor; ?></div>
      <strong class="num"><?= (int)$jumlah ?> dari <?= (int)$min ?></strong> bimbingan selesai<?= $jumlah >= $min ? '. Syarat sidang terpenuhi.' : '.' ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Belum ada bimbingan</strong><?= $role === 'mahasiswa' && $disetujui ? 'Ajukan bimbingan pertama Anda.' : 'Data bimbingan akan muncul di sini.' ?></div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr>
      <?php if ($role !== 'mahasiswa'): ?><th>Mahasiswa</th><?php endif; ?>
      <th>Tanggal</th><th>Topik dan hasil</th>
      <?php if ($role !== 'dosen'): ?><th>Pembimbing</th><?php endif; ?>
      <th>Status</th><th></th>
    </tr></thead>
    <tbody>
    <?php foreach ($daftar as $b): ?>
      <tr>
        <?php if ($role !== 'mahasiswa'): ?><td><?= e($b['nama_mahasiswa']) ?><br><small class="num"><?= e($b['nim']) ?></small></td><?php endif; ?>
        <td class="num"><?= e(tgl($b['tanggal_bimbingan'])) ?></td>
        <td><strong><?= e($b['topik']) ?></strong>
          <?php if ($b['hasil_bimbingan']): ?><br><small><?= nl2br(e($b['hasil_bimbingan'])) ?></small><?php endif; ?></td>
        <?php if ($role !== 'dosen'): ?><td><?= e($b['nama_pembimbing']) ?></td><?php endif; ?>
        <td><?= badge($b['status']) ?></td>
        <td class="r"><div class="row-actions">
          <?php if ($role === 'mahasiswa' && $b['status'] === 'Diajukan'): ?>
            <a class="btn btn-quiet" href="<?= e(url('bimbingan/edit', ['id' => $b['id_bimbingan']])) ?>">Ubah</a>
            <?= aksi_post('bimbingan/hapus', ['id' => $b['id_bimbingan']], 'Hapus', 'btn btn-quiet', 'Hapus permintaan bimbingan ini?') ?>
          <?php elseif ($role === 'dosen'): ?>
            <?php if ($b['status'] === 'Diajukan'): ?>
              <?= aksi_post('bimbingan/konfirmasi', ['id' => $b['id_bimbingan']], 'Konfirmasi', 'btn btn-primary') ?>
            <?php elseif ($b['status'] === 'Dikonfirmasi'): ?>
              <a class="btn btn-primary" href="<?= e(url('bimbingan/hasil', ['id' => $b['id_bimbingan']])) ?>">Catat hasil</a>
            <?php else: ?>
              <a class="btn btn-quiet" href="<?= e(url('bimbingan/hasil', ['id' => $b['id_bimbingan']])) ?>">Ubah catatan</a>
            <?php endif; ?>
          <?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
