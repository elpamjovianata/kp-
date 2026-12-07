<div class="page-head">
  <div>
    <h1>Data dosen</h1>
    <p>Satu dosen dapat berperan sebagai Dosen PA, pembimbing, dan penguji sekaligus.</p>
  </div>
  <div class="actions"><a class="btn btn-primary" href="<?= e(url('dosen/create')) ?>">Tambah dosen</a></div>
</div>

<form class="searchbar" method="get" action="<?= e(url()) ?>">
  <input type="hidden" name="r" value="dosen/index">
  <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari NIP atau nama" aria-label="Cari dosen">
  <button class="btn" type="submit">Cari</button>
</form>

<section class="panel flush">
<?php if (!$daftar): ?>
  <div class="empty"><strong>Tidak ada data</strong><?= $cari !== '' ? 'Coba kata kunci lain.' : 'Tambahkan dosen pertama.' ?></div>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <thead><tr><th>NIP dan nama</th><th>Kontak</th><th>Peran</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $d): $p = $peran[$d['nip']]; ?>
      <tr>
        <td><strong class="num"><?= e($d['nip']) ?></strong><br><?= e($d['nama']) ?></td>
        <td><?= e($d['email']) ?><br><small><?= e($d['no_hp'] ?? '-') ?></small></td>
        <td class="num"><small>PA <?= (int)$p['PA'] ?> · Pembimbing <?= (int)$p['Pembimbing'] ?> · Penguji <?= (int)$p['Penguji'] ?></small></td>
        <td class="r"><div class="row-actions">
          <a class="btn btn-quiet" href="<?= e(url('dosen/edit', ['nip' => $d['nip']])) ?>">Ubah</a>
          <?= aksi_post('dosen/resetpassword', ['nip' => $d['nip']], 'Reset password', 'btn btn-quiet', 'Kembalikan password ' . $d['nip'] . ' ke NIP?') ?>
          <?= aksi_post('dosen/hapus', ['nip' => $d['nip']], 'Hapus', 'btn btn-quiet', 'Hapus dosen ini?') ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</section>
