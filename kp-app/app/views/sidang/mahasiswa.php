<header class="page-head"><h1>Sidang KP</h1><p class="muted">Bimbingan selesai: <span class="mono"><?= $jumlah ?></span> dari minimal <?= Bimbingan::MINIMAL ?>.</p></header>
<?php if ($halangan): ?>
    <div class="alert alert-info"><?= e($halangan) ?></div>
<?php else: ?>
<?php if (!$edit): ?><div class="alert alert-success">Syarat sidang terpenuhi.</div><?php endif ?>
<section class="panel">
    <h2><?= $edit ? 'Ubah jadwal sidang' : 'Daftar sidang' ?></h2>
    <form method="post" action="<?= e(url('sidang.simpan')) ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit?->idSidang) ?>">
        <label for="tanggalSidang">Tanggal sidang yang diajukan</label>
        <input type="date" id="tanggalSidang" name="tanggalSidang" min="<?= date('Y-m-d') ?>" required value="<?= e(old($old, 'tanggalSidang')) ?>"<?= invalid($errors, 'tanggalSidang') ?>>
        <p class="help">Hari ini atau sesudahnya.</p>
        <?= field_error($errors, 'tanggalSidang') ?>
        <label for="idDosenPenguji">Dosen Penguji</label>
        <select id="idDosenPenguji" name="idDosenPenguji" required<?= invalid($errors, 'idDosenPenguji') ?>>
            <option value="">Pilih dosen</option>
            <?php foreach ($dosen as $id => $nama): ?>
                <option value="<?= (int) $id ?>"<?= old($old, 'idDosenPenguji') === (string) $id ? ' selected' : '' ?>><?= e($nama) ?></option>
            <?php endforeach ?>
        </select>
        <?= field_error($errors, 'idDosenPenguji') ?>
        <div class="actions">
            <button class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Daftar sidang' ?></button>
            <?php if ($edit): ?><a class="btn" href="<?= e(url('sidang')) ?>">Batal</a><?php endif ?>
        </div>
    </form>
</section>
<?php endif ?>
<section>
    <h2>Data sidang</h2>
    <?php if (!$riwayat): ?><p class="empty">Belum ada pendaftaran sidang.</p><?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Dosen Penguji</th><th>Status sidang</th><th>Kelulusan</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $s): ?>
                <tr>
                    <td data-label="Tanggal" class="nowrap"><?= e(tgl($s->tanggalSidang)) ?></td>
                    <td data-label="Penguji"><?= e($s->info['nama_dosen']) ?></td>
                    <td data-label="Status"><?= badge($s->statusSidang) ?></td>
                    <td data-label="Kelulusan"><?= badge($s->nilai()?->statusKelulusan ?? 'Belum dinilai') ?></td>
                    <td data-label="Aksi" class="right">
                        <?php if ($s->statusSidang === 'Terdaftar'): ?>
                            <div class="row-actions">
                                <a class="btn btn-small" href="<?= e(url('sidang.ubah', ['id' => $s->idSidang])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('sidang.hapus')) ?>" data-confirm="Batalkan pendaftaran sidang ini?">
                                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s->idSidang ?>">
                                    <button class="btn btn-small btn-danger">Batalkan</button>
                                </form>
                            </div>
                        <?php else: ?>—<?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?php endif ?>
</section>
