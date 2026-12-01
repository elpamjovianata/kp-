<header class="page-head"><h1>Bimbingan</h1><p class="muted">Minimal <?= Bimbingan::MINIMAL ?> bimbingan selesai sebelum mendaftar sidang.</p></header>

<section class="meter">
    <p><strong class="mono"><?= $jumlah ?> / <?= Bimbingan::MINIMAL ?></strong> bimbingan selesai</p>
    <div class="steps" aria-hidden="true"><?php for ($i = 1; $i <= Bimbingan::MINIMAL; $i++): ?><span class="<?= $i <= $jumlah ? 'on' : '' ?>"></span><?php endfor ?></div>
    <?php if ($jumlah >= Bimbingan::MINIMAL): ?>
        <p>Memenuhi syarat mengikuti <a href="<?= e(url('sidang')) ?>">sidang KP</a>.</p>
    <?php else: ?>
        <p>Belum memenuhi syarat sidang KP. Kurang <?= Bimbingan::MINIMAL - $jumlah ?> kali.</p>
    <?php endif ?>
</section>

<?php if ($halangan): ?>
    <div class="alert alert-info"><?= e($halangan) ?></div>
<?php else: ?>
<section class="panel">
    <h2><?= $edit ? 'Ubah permintaan' : 'Ajukan bimbingan' ?></h2>
    <form method="post" action="<?= e(url('bimbingan.simpan')) ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit?->idBimbingan) ?>">
        <label for="tanggalBimbingan">Tanggal bimbingan</label>
        <input type="date" id="tanggalBimbingan" name="tanggalBimbingan" min="<?= date('Y-m-d') ?>" required value="<?= e(old($old, 'tanggalBimbingan')) ?>"<?= invalid($errors, 'tanggalBimbingan') ?>>
        <p class="help">Hari ini atau sesudahnya. Dosen dapat menyesuaikan saat konfirmasi.</p>
        <?= field_error($errors, 'tanggalBimbingan') ?>
        <label for="materi">Materi</label>
        <input id="materi" name="materi" maxlength="200" required value="<?= e(old($old, 'materi')) ?>"<?= invalid($errors, 'materi') ?>>
        <p class="help">Topik yang akan dibahas, 5–200 karakter.</p>
        <?= field_error($errors, 'materi') ?>
        <label for="idDosenPembimbing">Dosen Pembimbing</label>
        <select id="idDosenPembimbing" name="idDosenPembimbing" required<?= invalid($errors, 'idDosenPembimbing') ?>>
            <option value="">Pilih dosen</option>
            <?php foreach ($dosen as $id => $nama): ?>
                <option value="<?= (int) $id ?>"<?= old($old, 'idDosenPembimbing') === (string) $id ? ' selected' : '' ?>><?= e($nama) ?></option>
            <?php endforeach ?>
        </select>
        <?= field_error($errors, 'idDosenPembimbing') ?>
        <div class="actions">
            <button class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Kirim permintaan' ?></button>
            <?php if ($edit): ?><a class="btn" href="<?= e(url('bimbingan')) ?>">Batal</a><?php endif ?>
        </div>
    </form>
</section>
<?php endif ?>

<section>
    <h2>Riwayat bimbingan</h2>
    <?php if (!$riwayat): ?><p class="empty">Belum ada bimbingan.</p><?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Materi dan hasil</th><th>Pembimbing</th><th>Status</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $b): ?>
                <tr>
                    <td data-label="Tanggal" class="nowrap"><?= e(tgl($b->tanggalBimbingan)) ?></td>
                    <td data-label="Materi"><div><?= e($b->materi) ?><?php if ($b->hasilBimbingan): ?><small><?= nl2br(e($b->hasilBimbingan)) ?></small><?php endif ?></div></td>
                    <td data-label="Pembimbing"><?= e($b->info['nama_dosen']) ?></td>
                    <td data-label="Status"><?= badge($b->status) ?></td>
                    <td data-label="Aksi" class="right">
                        <?php if ($b->status === 'Diajukan'): ?>
                            <div class="row-actions">
                                <a class="btn btn-small" href="<?= e(url('bimbingan.ubah', ['id' => $b->idBimbingan])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('bimbingan.hapus')) ?>" data-confirm="Batalkan permintaan bimbingan ini?">
                                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $b->idBimbingan ?>">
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
