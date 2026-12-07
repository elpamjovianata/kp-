<div class="page-head">
  <div>
    <h1>Data mahasiswa</h1>
    <p>Mendaftarkan NIM langsung menghubungkannya ke dosen pembimbing dan Dosen PA. Mahasiswa tidak memilih sendiri.</p>
  </div>
  <div class="actions"><a class="btn btn-primary" href="<?= e(url('mahasiswa/create')) ?>">Tambah mahasiswa</a></div>
</div>

<form class="searchbar" method="get" action="<?= e(url()) ?>">
  <input type="hidden" name="r" value="mahasiswa/index">
  <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari NIM atau nama" aria-label="Cari mahasiswa">
  <button class="btn" type="submit">Cari</button>
</form>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Tidak ada data</strong><?= $cari !== '' ? 'Coba kata kunci lain.' : 'Tambahkan mahasiswa pertama.' ?></div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr><th>NIM dan nama</th><th>Program studi</th><th>Dosen pembimbing</th><th>Dosen PA</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $m): ?>
      <tr>
        <td><strong class="num"><?= e($m['nim']) ?></strong><br><?= e($m['nama']) ?><br><small><?= e($m['email']) ?></small></td>
        <td><?= e($m['program_studi']) ?><br><small>Angkatan <?= e($m['angkatan']) ?></small></td>
        <td><?= e($m['nama_pembimbing']) ?></td>
        <td><?= e($m['nama_pa']) ?></td>
        <td class="r"><div class="row-actions">
          <a class="btn btn-quiet" href="<?= e(url('mahasiswa/edit', ['nim' => $m['nim']])) ?>">Ubah</a>
          <?= aksi_post('mahasiswa/resetpassword', ['nim' => $m['nim']], 'Reset password', 'btn btn-quiet', 'Kembalikan password ' . $m['nim'] . ' ke NIM?') ?>
          <?= aksi_post('mahasiswa/hapus', ['nim' => $m['nim']], 'Hapus', 'btn btn-quiet', 'Hapus mahasiswa ini beserta seluruh data KP-nya?') ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
