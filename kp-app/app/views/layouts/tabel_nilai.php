<div class="table-wrap">
    <table>
        <thead><tr><th>NIM</th><th>Mahasiswa</th><th>Penguji</th><th>Tanggal sidang</th><th class="right">Nilai</th><th>Kelulusan</th></tr></thead>
        <tbody>
        <?php foreach ($baris as $s): $n = $s->nilai(); ?>
            <tr>
                <td data-label="NIM" class="mono"><?= e($s->info['nim']) ?></td>
                <td data-label="Mahasiswa"><?= e($s->info['nama_mahasiswa']) ?></td>
                <td data-label="Penguji"><?= e($s->info['nama_dosen']) ?></td>
                <td data-label="Tanggal" class="nowrap"><?= e(tgl($s->tanggalSidang)) ?></td>
                <td data-label="Nilai" class="right mono"><?= $n ? e(angka($n->nilai)) : '—' ?></td>
                <td data-label="Kelulusan"><?= badge($n?->statusKelulusan ?? 'Belum dinilai') ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
