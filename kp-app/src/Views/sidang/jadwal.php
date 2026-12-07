<div class="page-head">
  <div>
    <h1>Jadwalkan sidang</h1>
    <p><?= e($s['nama_mahasiswa']) ?> (<?= e($s['nim']) ?>). PA: <?= e($s['nama_pa']) ?>. Pembimbing: <?= e($s['nama_pembimbing']) ?>.</p>
  </div>
</div>
<div class="panel">
  <form method="post" action="<?= e(url('sidang/jadwal', ['id' => $s['id_sidang']])) ?>" class="form">
    <?= csrf_field() ?>
    <div class="field">
      <label for="nip_penguji">Dosen penguji</label>
      <select id="nip_penguji" name="nip_penguji" required>
        <option value="">Pilih dosen</option>
        <?php $pilih = old('nip_penguji', $s['nip_penguji'] ?? ''); foreach ($dosen as $d): ?>
          <option value="<?= e($d['nip']) ?>"<?= $pilih === $d['nip'] ? ' selected' : '' ?>><?= e($d['nama']) ?> (<?= e($d['nip']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="grid-2">
      <div class="field">
        <label for="tanggal_sidang">Tanggal sidang</label>
        <input type="date" id="tanggal_sidang" name="tanggal_sidang" value="<?= e(old('tanggal_sidang', $s['tanggal_sidang'] ?? '')) ?>" required>
      </div>
      <div class="field">
        <label for="ruang">Ruang atau tautan</label>
        <input type="text" id="ruang" name="ruang" maxlength="50" value="<?= e(old('ruang', $s['ruang'] ?? '')) ?>" required>
      </div>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Simpan jadwal</button>
      <a class="btn" href="<?= e(url('sidang/index')) ?>">Batal</a>
    </div>
  </form>
</div>
