<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>

<form method="GET">
    <label>Выберите число:
        <select name="n">
            <?php for ($k = 2; $k <= 9; $k++): ?>
                <option value="<?= $k ?>" <?= (isset($_GET['n']) && (int)$_GET['n'] === $k) ? 'selected' : '' ?>>
                    <?= $k ?>
                </option>
            <?php endfor; ?>
        </select>
    </label>
    <button type="submit">Показать</button>
</form>

<?php
if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];
    echo "<h2>Таблица умножения на $n</h2>";
    echo "<table border='1' cellpadding='5'>";
    for ($i = 1; $i <= 10; $i++) {
        $res = $n * $i;
        $style = ($res % 2 == 0) ? ' style="background:#ffe9d2"' : '';
        echo "<tr$style><td>$n × $i</td><td>$res</td></tr>";
    }
    echo "</table>";
} else {
    echo '<p>Выберите число и нажмите "Показать"</p>';
}
?>

</body>
</html>
