<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kesalahan <?= (int) $status ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="guest">
<main class="login">
    <p class="mono muted"><?= (int) $status ?></p>
    <h1>Permintaan tidak dapat diproses</h1>
    <p><?= e($message) ?></p>
    <p><a class="btn" href="index.php?r=dashboard">Kembali ke beranda</a></p>
</main>
</body>
</html>
