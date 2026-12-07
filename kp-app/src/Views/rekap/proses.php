<div class="page-head">
  <div>
    <h1>Rekap nilai</h1>
    <p><?= e($s['nama_mahasiswa']) ?> (<?= e($s['nim']) ?>) · <?= badge($s['status']) ?></p>
  </div>
  <div class="actions"><a class="btn" href="<?= e(url('rekap/index')) ?>">Kembali</a></div>
</div>

<div class="stack">
  <section class="panel">
    <h2>Nilai dari dosen</h2>
    <div class="nilai-grid">
      <?php foreach (['PA' => 'Dosen PA', 'Pembimbing' => 'Dosen pembimbing', 'Penguji' => 'Dosen penguji'] as $k => $l): ?>
        <div class="nilai-box">
          <div class="role"><?= e($l) ?></div>
          <b><?= e(angka($nilai[$k]['nilai'])) ?></b>
          <div><small><?= e($nilai[$k]['nama_dosen']) ?></small></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="panel">
    <h2>Nilai praktik lapangan</h2>
    <p class="muted">Nilai eksternal dari instansi tempat KP. Koordinator berkoordinasi dengan para dosen sebelum menetapkan hasil.</p>
    <form method="post" action="<?= e(url('rekap/proses', ['id' => $s['id_sidang']])) ?>" class="form">
      <?= csrf_field() ?>
      <div class="field" style="max-width:220px">
        <label for="nilai_praktik">Nilai (0 sampai 100)</label>
        <input type="text" inputmode="decimal" id="nilai_praktik" name="nilai_praktik" value="<?= e($praktik) ?>" required>
      </div>
      <div class="form-actions">
        <button class="btn" type="submit" name="aksi" value="hitung">Hitung rekap</button>
        <button class="btn btn-primary" type="submit" name="aksi" value="simpan">Simpan rekap</button>
      </div>
    </form>
  </section>

  <?php if ($hasil): ?>
  <section class="panel">
    <h2>Hasil hitung (belum disimpan)</h2>
    <div style="display:flex;flex-wrap:wrap;gap:16px 40px;align-items:baseline;margin-bottom:12px">
      <div class="hasil"><?= e(angka($hasil['nilai_akhir'])) ?></div>
      <div><?= badge($hasil['status']) ?></div>
    </div>
    <dl class="kv">
      <dt>Rata-rata nilai dosen</dt><dd class="num"><?= e(angka($hasil['rata_dosen'])) ?> × <?= e(config('bobot.sidang')) ?></dd>
      <dt>Nilai praktik lapangan</dt><dd class="num"><?= e(angka($hasil['praktik'])) ?> × <?= e(config('bobot.praktik')) ?></dd>
      <dt>Batas lulus</dt><dd>Lebih dari <?= (int)config('nilai_lulus_di_atas') ?></dd>
    </dl>
  </section>
  <?php endif; ?>

  <?php if ($rekap): ?>
  <section class="panel">
    <h2>Rekap tersimpan</h2>
    <dl class="kv">
      <dt>Nilai akhir</dt><dd class="num"><strong><?= e(angka($rekap['nilai_akhir'])) ?></strong> <?= badge($rekap['status_kelulusan']) ?></dd>
      <dt>Disimpan</dt><dd><?= e(tgl_waktu($rekap['tanggal_rekap'])) ?></dd>
    </dl>
  </section>
  <?php endif; ?>
</div>
