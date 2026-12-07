<div class="page-head">
  <div>
    <h1>Input nilai sidang</h1>
    <p><?= e($s['nama_mahasiswa']) ?> (<?= e($s['nim']) ?>) · <?= badge($s['status']) ?> · Nilai masuk <?= (int)$s['jumlah_nilai'] ?> dari 3.</p>
  </div>
  <div class="actions"><a class="btn" href="<?= e(url('sidang/index')) ?>">Kembali</a></div>
</div>

<div class="stack">
<?php foreach ($peran as $p): $ada = $nilai[$p] ?? null; ?>
  <section class="panel">
    <h2>Nilai sebagai <?= e($p === 'PA' ? 'Dosen PA' : ($p === 'Pembimbing' ? 'Dosen pembimbing' : 'Dosen penguji')) ?></h2>
    <?php if ($ada): ?><p class="muted">Tersimpan <?= e(angka($ada['nilai'])) ?> pada <?= e(tgl_waktu($ada['tanggal_input'])) ?>. Anda dapat memperbaruinya sampai koordinator merekap.</p><?php endif; ?>
    <form method="post" action="<?= e(url('sidang/nilai', ['id' => $s['id_sidang']])) ?>" class="form">
      <?= csrf_field() ?>
      <input type="hidden" name="peran" value="<?= e($p) ?>">
      <div class="field" style="max-width:200px">
        <label for="nilai-<?= e($p) ?>">Nilai (0 sampai 100)</label>
        <input type="text" inputmode="decimal" id="nilai-<?= e($p) ?>" name="nilai" value="<?= $ada ? e(number_format((float)$ada['nilai'], 2, '.', '')) : '' ?>" required>
      </div>
      <div class="form-actions"><button class="btn btn-primary" type="submit"><?= $ada ? 'Perbarui nilai' : 'Simpan nilai' ?></button></div>
    </form>
  </section>
<?php endforeach; ?>
</div>
