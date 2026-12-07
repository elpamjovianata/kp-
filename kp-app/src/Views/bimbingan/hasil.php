<div class="page-head">
  <div>
    <h1>Hasil bimbingan</h1>
    <p><?= e($b['nama_mahasiswa']) ?> (<?= e($b['nim']) ?>) · <?= e(tgl($b['tanggal_bimbingan'])) ?> · <?= badge($b['status']) ?></p>
  </div>
</div>
<div class="panel">
  <dl class="kv" style="margin-bottom:16px"><dt>Topik</dt><dd><?= e($b['topik']) ?></dd></dl>
  <form method="post" action="<?= e(url('bimbingan/hasil', ['id' => $b['id_bimbingan']])) ?>" class="form wide">
    <?= csrf_field() ?>
    <div class="field">
      <label for="hasil_bimbingan">Arahan dan evaluasi</label>
      <textarea id="hasil_bimbingan" name="hasil_bimbingan" maxlength="5000" required><?= e(old('hasil_bimbingan', $b['hasil_bimbingan'] ?? '')) ?></textarea>
      <span class="hint">Setelah disimpan, bimbingan ini dihitung sebagai selesai.</span>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Simpan hasil</button>
      <a class="btn" href="<?= e(url('bimbingan/index')) ?>">Batal</a>
    </div>
  </form>
</div>
