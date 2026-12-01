<?php
$login = "petrov";

$part1 = mb_strtoupper(mb_substr($login, 0, 3));
$part2 = rand(100, 999);
$symbols = ["!", "#", "$", "%"];
$part3 = $symbols[rand(0, count($symbols) - 1)];

$password = $part1 . $part2 . $part3;

echo "Сгенерированный пароль: $password<br>";
echo "Длина пароля: " . mb_strlen($password) . " символов<br>";

if (mb_strlen($password) < 8) {
    $password = str_pad($password, 8, "!", STR_PAD_RIGHT);
    echo "Пароль был дополнен до 8 символов.<br>";
}

$visible = mb_substr($password, 0, 2);
$hidden = str_repeat("*", mb_strlen($password) - 2);
$masked = $visible . $hidden;

echo "Итоговый пароль: $password<br>";
echo "Замаскированный вид: $masked<br>";

?>