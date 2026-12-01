<?php $r = $rekap->ringkasan(); ?>
<dl class="stats">
    <div><dt>Mahasiswa</dt><dd><?= $rekap->jumlahMahasiswa ?></dd></div>
    <div><dt>Lulus</dt><dd><?= $r['lulus'] ?></dd></div>
    <div><dt>Tidak lulus</dt><dd><?= $r['tidakLulus'] ?></dd></div>
    <div><dt>Rata-rata</dt><dd><?= angka($r['rata']) ?></dd></div>
    <div><dt>Tertinggi</dt><dd><?= angka($r['tertinggi']) ?></dd></div>
    <div><dt>Terendah</dt><dd><?= angka($r['terendah']) ?></dd></div>
</dl>
