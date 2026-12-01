<header class="page-head">
    <h1>Pengajuan KP</h1>
    <p class="muted">Pengajuan diperiksa Dosen PA. Bimbingan terbuka setelah disetujui.</p>
</header>

<?php $terakhir = $riwayat[0] ?? null; ?>
<?php if ($mode === 'ulang'): ?>
    <div class="alert alert-error">
        <strong>Pengajuan terakhir ditolak.</strong> Catatan Dosen PA: <?= e($terakhir->catatan) ?>
    </div>
<?php elseif ($mode === null && $terakhir->status === 'Disetujui'): ?>
    <div class="alert alert-success">Pengajuan KP disetujui. Anda dapat melanjutkan ke <a href="<?= e(url('bimbingan')) ?>">bimbingan</a>.</div>
<?php elseif ($mode === null): ?>
    <div class="alert alert-info">Pengajuan sedang menunggu pemeriksaan Dosen PA. Anda masih dapat mengubah atau membatalkannya.</div>
<?php endif ?>

<?php if ($mode !== null): ?>
<section class="panel">
    <h2><?= ['baru' => 'Form pengajuan', 'ulang' => 'Perbaiki dan ajukan ulang', 'ubah' => 'Ubah pengajuan'][$mode] ?></h2>
    <form method="post" action="<?= e(url('pengajuan.simpan')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="<?= e($mode) ?>">
        <input type="hidden" name="id" value="<?= e($edit?->idPengajuan) ?>">
        <label for="judulKP">Judul KP</label>
        <input id="judulKP" name="judulKP" maxlength="200" required value="<?= e(old($old, 'judulKP')) ?>"<?= invalid($errors, 'judulKP') ?>>
        <p class="help">10–200 karakter.</p>
        <?= field_error($errors, 'judulKP') ?>

        <label for="namaPerusahaan">Nama perusahaan atau instansi</label>
        <input id="namaPerusahaan" name="namaPerusahaan" maxlength="150" required value="<?= e(old($old, 'namaPerusahaan')) ?>"<?= invalid($errors, 'namaPerusahaan') ?>>
        <p class="help">3–150 karakter.</p>
        <?= field_error($errors, 'namaPerusahaan') ?>

        <label for="idDosenPA">Dosen PA</label>
        <select id="idDosenPA" name="idDosenPA" required<?= invalid($errors, 'idDosenPA') ?>>
            <option value="">Pilih dosen</option>
            <?php foreach ($dosen as $id => $nama): ?>
                <option value="<?= (int) $id ?>"<?= old($old, 'idDosenPA') === (string) $id ? ' selected' : '' ?>><?= e($nama) ?></option>
            <?php endforeach ?>
        </select>
        <?= field_error($errors, 'idDosenPA') ?>

        <div class="actions">
            <button class="btn btn-primary"><?= $mode === 'ubah' ? 'Simpan perubahan' : ($mode === 'ulang' ? 'Ajukan ulang' : 'Kirim pengajuan') ?></button>
            <?php if ($mode === 'ubah'): ?><a class="btn" href="<?= e(url('pengajuan')) ?>">Batal</a><?php endif ?>
        </div>
    </form>
</section>
<?php endif ?>

<section>
    <h2>Status dan riwayat</h2>
    <?php if (!$riwayat): ?>
        <p class="empty">Belum ada pengajuan.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Tanggal</th><th>Judul dan perusahaan</th><th>Dosen PA</th><th>Status</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $p): ?>
                <tr>
                    <td data-label="ID" class="mono">PG-<?= str_pad((string) $p->idPengajuan, 4, '0', STR_PAD_LEFT) ?></td>
                    <td data-label="Tanggal" class="nowrap"><?= e(tgl($p->tanggalPengajuan)) ?></td>
                    <td data-label="Judul"><div><?= e($p->judulKP) ?><small><?= e($p->namaPerusahaan) ?></small><?php if ($p->catatan): ?><small>Catatan: <?= e($p->catatan) ?></small><?php endif ?></div></td>
                    <td data-label="Dosen PA"><?= e($p->info['nama_dosen']) ?></td>
                    <td data-label="Status"><?= badge($p->status) ?></td>
                    <td data-label="Aksi" class="right">
                        <?php if ($p->status === 'Menunggu'): ?>
                            <div class="row-actions">
                                <a class="btn btn-small" href="<?= e(url('pengajuan.ubah', ['id' => $p->idPengajuan])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('pengajuan.hapus')) ?>" data-confirm="Batalkan pengajuan ini?">
                                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p->idPengajuan ?>">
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
