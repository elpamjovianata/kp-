<div class="page-head">
  <div><h1>Notifikasi</h1><p>Pemberitahuan tentang pengajuan, bimbingan, sidang, dan hasil.</p></div>
  <?php if ($daftar): ?><div class="actions"><?= aksi_post('notifikasi/semua', [], 'Tandai semua dibaca', 'btn') ?></div><?php endif; ?>
</div>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Belum ada notifikasi</strong>Pemberitahuan baru akan muncul di sini.</div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <tbody>
    <?php foreach ($daftar as $n): ?>
      <tr>
        <td style="width:100%">
          <?php if (!$n['sudah_dibaca']): ?><span class="badge badge-info">Baru</span> <?php endif; ?>
          <?= e($n['pesan']) ?><br><small class="num"><?= e(tgl_waktu($n['tanggal_dibuat'])) ?></small>
        </td>
        <td class="r"><div class="row-actions">
          <?php if (!$n['sudah_dibaca']): ?><?= aksi_post('notifikasi/baca', ['id' => $n['id_notifikasi']], 'Tandai dibaca') ?><?php endif; ?>
          <?= aksi_post('notifikasi/hapus', ['id' => $n['id_notifikasi']], 'Hapus') ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
