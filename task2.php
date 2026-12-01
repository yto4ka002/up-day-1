<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>

<h2>Анкета абитуриента</h2>

<form method="POST">
    <p>
        <label>ФИО: <input type="text" name="fio"></label>
    </p>
    <p>
        <label>Возраст: <input type="number" name="age"></label>
    </p>
    <p>
        <label>Любимый язык программирования:
            <select name="lang">
                <option value="PHP">PHP</option>
                <option value="Python">Python</option>
                <option value="JavaScript">JavaScript</option>
                <option value="C++">C++</option>
            </select>
        </label>
    </p>
    <p>
        <label><input type="checkbox" name="agree"> Согласен на обработку данных</label>
    </p>
    <button type="submit">Отправить</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = trim($_POST['fio'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);

    if ($fio === '' || $lang === '') {
        echo '<p style="color:red">Заполните все поля!</p>';
    } elseif ($age < 14) {
        echo '<p style="color:red">Возраст не указан или меньше 14 лет!</p>';
    } elseif (!$agree) {
        echo '<p style="color:red">Без согласия анкета не принимается</p>';
    } else {
        echo '<div style="border:1px solid #ccc; padding:10px; margin-top:15px;">';
        echo '<strong>Анкета принята!</strong><br>';
        echo 'Имя: ' . htmlspecialchars($fio) . '<br>';
        echo 'Возраст: ' . htmlspecialchars((string)$age) . '<br>';
        echo 'Любимый язык: ' . htmlspecialchars($lang) . '<br>';
        if ($lang === 'PHP') {
            echo 'Отличный выбор!';
        }
        echo '</div>';
    }
}
?>

</body>
</html>
