<div class="page-head">
    <h1><?= e(['mahasiswa' => 'Judul KP', 'dosen_pa' => 'Pengajuan Judul', 'dosen_pembimbing' => 'Mahasiswa Bimbingan', 'koordinator' => 'Data KP'][$user->getRole()]) ?></h1>
    <?php if ($user instanceof App\Models\Mahasiswa && $user->bolehMengajukanJudul()): ?>
        <a class="btn btn-primary" href="<?= e(url('kp.create')) ?>">Ajukan judul KP</a>
    <?php endif ?>
</div>
<form class="filters" method="get" action="index.php">
    <input type="hidden" name="r" value="kp.index">
    <label class="grow">Cari
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Judul, instansi, nama, atau NIM">
    </label>
    <label>Status judul
        <select name="status">
            <option value="">Semua</option>
            <?php foreach (App\Models\KerjaPraktik::STATUS_JUDUL as $s): ?>
                <option<?= $status === $s ? ' selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button class="btn" type="submit">Terapkan</button>
    <?php if ($q !== '' || $status !== ''): ?><a href="<?= e(url('kp.index')) ?>">Reset</a><?php endif ?>
</form>
<div class="table-wrap">
    <table>
        <thead><tr><th>NIM / Nama</th><th>Judul / Instansi</th><th class="date">Diajukan</th><th class="num">ACC</th><th>Status</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $kp): ?>
            <tr>
                <td><span class="mono"><?= e($kp->getNim()) ?></span><small><?= e($kp->getNamaMahasiswa()) ?></small></td>
                <td class="wide"><?= e($kp->getJudul()) ?><small><?= e($kp->getInstansi()) ?></small></td>
                <td class="date"><?= e(format_date($kp->getTanggalPengajuan())) ?></td>
                <td class="num"><?= $kp->getJumlahBimbinganAcc() ?></td>
                <td><?= badge($kp->getStatusJudul()) ?></td>
                <td class="actions"><a href="<?= e(url('kp.show', ['id' => $kp->getIdKP()])) ?>"><?= $user->getRole() === 'dosen_pa' && $kp->getStatusJudul() === 'MENUNGGU' ? 'Putuskan' : 'Detail' ?></a></td>
            </tr>
        <?php endforeach ?>
        <?php if ($daftar === []): ?><tr><td colspan="6" class="empty">Tidak ada pengajuan yang cocok.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?php require BASE_PATH . '/views/partials/pager.php' ?>
