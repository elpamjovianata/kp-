<div class="page-head">
  <div>
    <h1>Nilai KP</h1>
    <p>Lihat nilai ketiga dosen, input nilai praktik lapangan, lalu rekap untuk menetapkan Lulus atau Tidak Lulus.</p>
  </div>
  <div class="actions"><a class="btn" href="<?= e(url('rekap/ekspor')) ?>">Unduh CSV</a></div>
</div>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Belum ada sidang</strong>Nilai akan muncul setelah sidang didaftarkan.</div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr>
      <th>Mahasiswa</th><th class="r">Nilai dosen</th><th class="r">Rata-rata</th><th class="r">Praktik lapangan</th><th class="r">Nilai akhir</th><th>Status</th><th></th>
    </tr></thead>
    <tbody>
    <?php foreach ($daftar as $r): $lengkap = (int)$r['jumlah_nilai'] >= $min; $final = in_array($r['status'], ['Lulus', 'Tidak Lulus'], true); ?>
      <tr>
        <td><?= e($r['nama_mahasiswa']) ?><br><small class="num"><?= e($r['nim']) ?></small></td>
        <td class="r num">
          <?= (int)$r['jumlah_nilai'] ?> / <?= $min ?>
          <?php if (!$lengkap): ?><br><small style="color:var(--warn)">belum lengkap</small><?php endif; ?>
        </td>
        <td class="r num"><?= $r['rata_dosen'] !== null ? e(angka($r['rata_dosen'])) : '-' ?></td>
        <td class="r num"><?= e(angka($r['nilai_praktik_lapangan'])) ?></td>
        <td class="r num"><strong><?= e(angka($r['nilai_akhir'])) ?></strong></td>
        <td><?= badge($r['status']) ?></td>
        <td class="r"><div class="row-actions">
          <?php if ($final): ?>
            <a class="btn btn-quiet" href="<?= e(url('rekap/proses', ['id' => $r['id_sidang']])) ?>">Lihat</a>
            <?= aksi_post('rekap/reset', ['id' => $r['id_sidang']], 'Batalkan', 'btn btn-quiet', 'Batalkan rekap dan kembalikan ke Menunggu Koordinator?') ?>
          <?php elseif ($lengkap): ?>
            <a class="btn btn-primary" href="<?= e(url('rekap/proses', ['id' => $r['id_sidang']])) ?>">Rekap</a>
          <?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
<p class="muted" style="margin-top:12px">Nilai akhir = rata-rata nilai tiga dosen × <?= e(config('bobot.sidang')) ?> + nilai praktik lapangan × <?= e(config('bobot.praktik')) ?>. Lulus jika lebih dari <?= (int)config('nilai_lulus_di_atas') ?>. Bobot diatur di config/config.php.</p>
