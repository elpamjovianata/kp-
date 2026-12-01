<form class="filters" method="get" action="index.php">
    <input type="hidden" name="r" value="<?= e(query('r')) ?>">
    <label>Status
        <select name="status">
            <option value="">Semua</option>
            <?php foreach ($options as $option): ?>
                <option<?= $status === $option ? ' selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button class="btn" type="submit">Terapkan</button>
</form>
