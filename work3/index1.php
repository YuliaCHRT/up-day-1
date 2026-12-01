<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>
<form method="get">
    <label>Выберите число:
        <select name="n">
            <?php for ($i = 2; $i <= 9; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </label>
    <button type="submit">Показать</button>
</form>

<?php if (isset($_GET['n'])): ?>
    <?php
    $n = (int)$_GET['n'];
    echo "<h2>Таблица умножения на $n</h2>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    for ($i = 1; $i <= 10; $i++) {
        $res = $n * $i;
        $style = ($res % 2 == 0) ? ' style="background:#ffe9d2"' : '';
        echo "<tr$style><td>$n × $i</td><td>$res</td></tr>";
    }
    echo "</table>";
    ?>
<?php else: ?>
    <p>Выберите число и нажмите "Показать".</p>
<?php endif; ?>

</body>
</html>
