<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>

<h1>Анкета абитуриента</h1>

<form method="post">
    <p>ФИО: <input type="text" name="fullname" required></p>
    <p>Возраст: <input type="number" name="age" min="1" required></p>
    <p>Любимый язык программирования:
        <select name="lang">
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
            <option value="JavaScript">JavaScript</option>
            <option value="C++">C++</option>
        </select>
    </p>
    <p><label><input type="checkbox" name="agree"> Согласен на обработку данных</label></p>
    <button type="submit">Отправить</button>
</form>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <?php
    $fullname = trim($_POST['fullname'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);

    $errors = [];

    if ($fullname === '') {
        $errors[] = "Не указано ФИО.";
    }
    if ($age < 14) {
        $errors[] = "Возраст должен быть не менее 14 лет.";
    }
    if (!$agree) {
        $errors[] = "Без согласия анкета не принимается.";
    }

    if (!empty($errors)) {
        echo '<p style="color:red;"><b>Ошибки:</b></p><ul>';
        foreach ($errors as $e) {
            echo "$e<br>";
        }
        echo '</ul>';
    } else {
        echo "<h2>Анкета принята!</h2>";
        echo "<p>Имя: " . htmlspecialchars($fullname) . "</p>";
        echo "<p>Возраст: " . htmlspecialchars((string)$age) . "</p>";
        echo "<p>Любимый язык: " . htmlspecialchars($lang) . "</p>";
        if ($lang === 'PHP') {
            echo "<p><i>Отличный выбор!</i></p>";
        }
    }
    ?>
<?php endif; ?>

</body>
</html>