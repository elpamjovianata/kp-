<?php
$role = $user->getRole();
$selesai = $sidang->getStatusSidang() === 'SELESAI';
$adaNilai = array_filter($penguji, static fn ($p) => $p['nilai_angka'] !== null) !== [];
$terpilih = array_column($penguji, 'id_user');
$bisaDinilai = $sidang->getStatusSidang() === 'DIJADWALKAN' && $sidang->getTanggal() <= today();
$lengkap = $sidang->nilaiLengkap();
?>
<div class="page-head"><div><h1>Sidang KP</h1><p class="muted"><span class="mono"><?= e($sidang->getIdSidang()) ?></span> · <?= badge($sidang->getStatusSidang()) ?></p></div></div>
<dl class="facts panel">
    <dt>Mahasiswa</dt><dd><?= e($mahasiswa->getNama()) ?> <span class="mono">(<?= e($mahasiswa->getNim()) ?>)</span></dd>
    <dt>Program studi</dt><dd><?= e($mahasiswa->getProdi()) ?>, angkatan <?= $mahasiswa->getAngkatan() ?></dd>
    <dt>Judul KP</dt><dd><?= e($kp->getJudul()) ?></dd>
    <dt>Instansi</dt><dd><?= e($kp->getInstansi()) ?></dd>
    <dt>Pembimbing</dt><dd><?= e($kp->getNamaDosenPembimbing()) ?></dd>
    <dt>Bimbingan ACC</dt><dd class="mono"><?= $kp->getJumlahBimbinganAcc() ?></dd>
    <dt>Proposal</dt><dd><?php if ($proposal): ?><a href="<?= e(url('proposal.download', ['id' => $kp->getIdKP()])) ?>">Unduh PDF</a><?php else: ?>Tidak ada<?php endif ?></dd>
    <dt>Tanggal sidang</dt><dd><?= e(format_date($sidang->getTanggal())) ?></dd>
    <dt>Ruang</dt><dd><?= e($sidang->getRuang() ?? '—') ?></dd>
    <dt>Dosen penguji</dt><dd><?= $penguji ? e(implode('; ', array_column($penguji, 'nama'))) : 'Belum ditentukan' ?></dd>
    <?php if ($selesai): ?>
        <dt>Nilai akhir</dt><dd class="mono"><?= e(format_score($sidang->getNilaiAkhir())) ?></dd>
        <dt>Kelulusan</dt><dd><?= badge($sidang->getStatusKelulusan()) ?></dd>
    <?php endif ?>
</dl>

<?php if ($role === 'mahasiswa' && $sidang->getStatusSidang() === 'DIAJUKAN'): ?>
    <details class="confirm">
        <summary>Batalkan pengajuan sidang</summary>
        <form method="post" action="<?= e(url('sidang.cancel')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($sidang->getIdSidang()) ?>">
            <button class="btn btn-danger">Ya, batalkan</button>
        </form>
    </details>
<?php endif ?>

<?php if ($role === 'koordinator' && !$selesai): ?>
    <div class="columns">
        <section>
            <h2>Atur jadwal</h2>
            <?php if ($adaNilai): ?><p class="note">Jadwal terkunci karena sudah ada nilai.</p><?php else: ?>
            <form class="panel stack" method="post" action="<?= e(url('sidang.schedule')) ?>">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($sidang->getIdSidang()) ?>">
                <div class="field">
                    <label for="tanggal">Tanggal sidang</label>
                    <input id="tanggal" type="date" name="tanggal" required min="<?= e(today()->format('Y-m-d')) ?>"
                           value="<?= e($old['tanggal'] ?? $sidang->getTanggal()?->format('Y-m-d') ?? '') ?>">
                    <?= field_error($errors, 'tanggal') ?>
                </div>
                <div class="field">
                    <label for="ruang">Ruang</label>
                    <input id="ruang" name="ruang" required maxlength="50" value="<?= e($old['ruang'] ?? $sidang->getRuang() ?? '') ?>">
                    <?= field_error($errors, 'ruang') ?>
                </div>
                <div><button class="btn btn-primary">Simpan jadwal</button></div>
            </form>
            <?php endif ?>
        </section>
        <section>
            <h2>Tentukan penguji</h2>
            <form class="panel stack" method="post" action="<?= e(url('sidang.examiners')) ?>">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($sidang->getIdSidang()) ?>">
                <fieldset>
                    <legend>Dosen penguji (minimal satu)</legend>
                    <?php foreach ($semuaPenguji as $d): ?>
                        <label class="check"><input type="checkbox" name="penguji[]" value="<?= e($d->getIdUser()) ?>"<?= in_array($d->getIdUser(), $terpilih, true) ? ' checked' : '' ?>>
                            <span><?= e($d->getNama()) ?><small><?= e($d->getBidangKeahlian()) ?></small></span></label>
                    <?php endforeach ?>
                    <?= field_error($errors, 'penguji') ?>
                </fieldset>
                <div><button class="btn btn-primary">Simpan penguji</button></div>
            </form>
        </section>
    </div>
<?php endif ?>

<?php if ($role === 'koordinator'): ?>
    <h2>Nilai dari penguji</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Penguji</th><th>Catatan</th><th class="num">Nilai</th></tr></thead>
            <tbody>
            <?php foreach ($penguji as $p): ?>
                <tr><td><?= e($p['nama']) ?></td><td class="wide pre"><?= e($p['catatan'] ?? '—') ?></td>
                    <td class="num"><?= e(format_score($p['nilai_angka'] === null ? null : (float) $p['nilai_angka'])) ?></td></tr>
            <?php endforeach ?>
            <?php if ($penguji === []): ?><tr><td colspan="3" class="empty">Penguji belum ditentukan.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
    <?php if (!$selesai): ?>
        <?php if ($lengkap && $bisaDinilai): ?>
            <form class="panel stack narrow" method="post" action="<?= e(url('nilai.finalize')) ?>">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($sidang->getIdSidang()) ?>">
                <p>Nilai akhir (rata-rata): <strong class="mono"><?= e(format_score($sidang->hitungNilaiAkhir())) ?></strong>.
                   LULUS bila lebih dari <?= (int) App\Models\SidangKP::BATAS_LULUS ?>. Setelah disimpan, nilai tidak dapat diubah.</p>
                <div><button class="btn btn-primary">Input nilai sidang</button></div>
            </form>
        <?php else: ?>
            <p class="note">Nilai akhir dapat diinput setelah tanggal sidang tiba dan seluruh penguji memberi nilai.</p>
        <?php endif ?>
    <?php endif ?>
<?php endif ?>

<?php if ($role === 'dosen_penguji'): ?>
    <?php $saya = array_values(array_filter($penguji, static fn ($p) => $p['id_user'] === $user->getIdUser()))[0]; ?>
    <h2>Penilaian Anda</h2>
    <?php if ($bisaDinilai): ?>
        <form class="panel stack narrow" method="post" action="<?= e(url('nilai.give')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($sidang->getIdSidang()) ?>">
            <div class="field short">
                <label for="nilai">Nilai (0–100)</label>
                <input id="nilai" name="nilai_angka" inputmode="decimal" class="mono" required
                       value="<?= e($old['nilai_angka'] ?? ($saya['nilai_angka'] === null ? '' : number_format((float) $saya['nilai_angka'], 2, '.', ''))) ?>">
                <p class="help">Maksimal 2 angka desimal.</p>
                <?= field_error($errors, 'nilai_angka') ?>
            </div>
            <div class="field">
                <label for="catatan">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" maxlength="1000"><?= e($old['catatan'] ?? $saya['catatan'] ?? '') ?></textarea>
                <?= field_error($errors, 'catatan') ?>
            </div>
            <div><button class="btn btn-primary">Simpan nilai</button></div>
        </form>
    <?php else: ?>
        <div class="panel">
            <p>Nilai Anda: <strong class="mono"><?= e(format_score($saya['nilai_angka'] === null ? null : (float) $saya['nilai_angka'])) ?></strong></p>
            <p class="muted"><?= $selesai ? 'Nilai sudah difinalkan.' : 'Penilaian dibuka pada tanggal sidang.' ?></p>
        </div>
    <?php endif ?>
<?php endif ?>
<p><a href="<?= e(url('sidang.index')) ?>">Kembali ke daftar sidang</a></p>
