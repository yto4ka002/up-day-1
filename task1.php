<?php
$login = "zhelnin";
$symbols = ["!", "#", "$", "%"];

$part1 = mb_strtoupper(mb_substr($login, 0, 3));
$part2 = rand(100, 999);
$part3 = $symbols[rand(0, count($symbols) - 1)];

$pass = $part1 . $part2 . $part3;
$len = mb_strlen($pass);

echo "Пароль: $pass<br>";
echo "Длина: $len<br>";

if ($len < 8) {
    $pass = $pass . str_repeat("!", 8 - $len);
    echo "Дополненный пароль: $pass<br>";
}

$masked = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) - 2);
echo "Маскированный: $masked";
?>
