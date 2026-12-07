<?php $role = $user['role']; ?>
<div class="page-head">
  <div>
    <h1><?= $role === 'dosen' ? 'Sidang dan nilai' : 'Sidang KP' ?></h1>
    <p><?= $role === 'dosen' ? 'Sidang yang melibatkan Anda sebagai Dosen PA, pembimbing, atau penguji. Nilai diinput saat sidang berlangsung.' : 'Jadwalkan sidang yang didaftarkan mahasiswa dan mulai saat sidang berlangsung.' ?></p>
  </div>
</div>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Belum ada sidang</strong>Pendaftaran sidang mahasiswa akan muncul di sini.</div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr>
      <th>Mahasiswa</th><th>Jadwal</th><th>Penguji</th><?php if ($role === 'dosen'): ?><th>Peran Anda</th><?php endif; ?><th>Status</th><th class="r">Nilai</th><th></th>
    </tr></thead>
    <tbody>
    <?php foreach ($daftar as $s): $id = $s['id_sidang']; ?>
      <tr>
        <td><?= e($s['nama_mahasiswa']) ?><br><small class="num"><?= e($s['nim']) ?></small></td>
        <td><?= $s['tanggal_sidang'] ? '<span class="num">' . e(tgl($s['tanggal_sidang'])) . '</span><br><small>' . e($s['ruang']) . '</small>' : '<small>Belum dijadwalkan</small>' ?></td>
        <td><?= e($s['nama_penguji'] ?? '-') ?></td>
        <?php if ($role === 'dosen'): ?>
          <td><?php foreach ($peran[$id] as $p): ?><span class="tag"><?= e($p) ?></span><?= isset($nilaiSaya[$id][$p]) ? '' : '' ?><?php endforeach; ?></td>
        <?php endif; ?>
        <td><?= badge($s['status']) ?></td>
        <td class="r num"><?= (int)$s['jumlah_nilai'] ?> / 3</td>
        <td class="r"><div class="row-actions">
          <?php if ($role === 'koordinator'): ?>
            <?php if ($s['status'] === 'Diajukan'): ?>
              <a class="btn btn-quiet" href="<?= e(url('sidang/jadwal', ['id' => $id])) ?>"><?= $s['tanggal_sidang'] ? 'Ubah jadwal' : 'Jadwalkan' ?></a>
              <?php if ($s['tanggal_sidang'] && $s['nip_penguji']): ?>
                <?= aksi_post('sidang/mulai', ['id' => $id], 'Mulai sidang', 'btn btn-primary', 'Tandai sidang berlangsung?') ?>
              <?php endif; ?>
              <?= aksi_post('sidang/hapus', ['id' => $id], 'Hapus', 'btn btn-quiet', 'Hapus pendaftaran sidang ini?') ?>
            <?php elseif ($s['status'] === 'Menunggu Koordinator'): ?>
              <a class="btn btn-primary" href="<?= e(url('rekap/proses', ['id' => $id])) ?>">Rekap</a>
            <?php elseif (in_array($s['status'], ['Lulus', 'Tidak Lulus'], true)): ?>
              <a class="btn btn-quiet" href="<?= e(url('rekap/proses', ['id' => $id])) ?>">Lihat rekap</a>
            <?php endif; ?>
          <?php else: ?>
            <?php if ($s['status'] === 'Diajukan' && $s['nip_penguji'] === $user['ref'] && $s['tanggal_sidang']): ?>
              <?= aksi_post('sidang/mulai', ['id' => $id], 'Mulai sidang', 'btn btn-primary', 'Tandai sidang berlangsung?') ?>
            <?php elseif (in_array($s['status'], ['Berlangsung', 'Menunggu Koordinator'], true)): ?>
              <a class="btn btn-primary" href="<?= e(url('sidang/nilai', ['id' => $id])) ?>">Input nilai</a>
            <?php endif; ?>
          <?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
