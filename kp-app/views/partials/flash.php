<?php foreach ($flashes as $f): ?>
    <div class="flash flash-<?= $f['type'] === 'success' ? 'ok' : 'bad' ?>" role="<?= $f['type'] === 'success' ? 'status' : 'alert' ?>"><?= e($f['message']) ?></div>
<?php endforeach ?>
