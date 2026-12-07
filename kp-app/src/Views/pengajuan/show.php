<?php $role = $user['role']; $bisaPutus = $role === 'dosen' && $p['status'] === 'Menunggu' && $p['nip_pa'] === $user['ref']; ?>
<div class="page-head">
  <div>
    <h1>Pengajuan KP</h1>
    <p><?= badge($p['status']) ?> &nbsp;Diajukan <?= e(tgl_waktu($p['tanggal_pengajuan'])) ?></p>
  </div>
  <div class="actions"><a class="btn" href="<?= e(url('pengajuan/index')) ?>">Kembali</a></div>
</div>

<div class="stack">
  <section class="panel">
    <dl class="kv">
      <dt>Mahasiswa</dt><dd><?= e($p['nama_mahasiswa']) ?> (<?= e($p['nim']) ?>), <?= e($p['program_studi']) ?></dd>
      <dt>Judul KP</dt><dd><?= e($p['judul_kp']) ?></dd>
      <dt>Instansi</dt><dd><?= e($p['nama_instansi']) ?></dd>
      <dt>Alamat</dt><dd><?= e($p['alamat_instansi']) ?></dd>
      <dt>Periode</dt><dd><?= e(tgl($p['tanggal_mulai'])) ?> s.d. <?= e(tgl($p['tanggal_selesai'])) ?></dd>
      <dt>Dosen PA</dt><dd><?= e($p['nama_pa']) ?></dd>
      <?php if ($p['tanggal_keputusan']): ?>
        <dt>Diputuskan</dt><dd><?= e(tgl_waktu($p['tanggal_keputusan'])) ?></dd>
      <?php endif; ?>
    </dl>
    <?php if ($p['catatan']): ?>
      <div class="note <?= $p['status'] === 'Ditolak' ? 'is-bad' : 'is-info' ?>" style="margin-top:16px"><strong>Catatan Dosen PA:</strong> <?= nl2br(e($p['catatan'])) ?></div>
    <?php endif; ?>
  </section>

  <?php if ($bisaPutus): ?>
  <section class="panel">
    <h2>Keputusan</h2>
    <form method="post" action="<?= e(url('pengajuan/keputusan', ['id' => $p['id_pengajuan']])) ?>" class="form">
      <?= csrf_field() ?>
      <div class="field">
        <label for="catatan">Catatan untuk mahasiswa</label>
        <textarea id="catatan" name="catatan" maxlength="2000"></textarea>
        <span class="hint">Opsional jika disetujui. Wajib diisi jika menolak.</span>
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit" name="keputusan" value="setujui">Setujui (ACC)</button>
        <button class="btn btn-danger" type="submit" name="keputusan" value="tolak">Tolak</button>
      </div>
    </form>
  </section>
  <?php endif; ?>
</div>
