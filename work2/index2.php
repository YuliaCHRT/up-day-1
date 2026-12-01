<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$items = explode(",", $data);
$names = [];
$prices = [];

foreach ($items as $item) {
    $item = trim($item);
    $parts = explode(":", $item);
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

function formatPrice($p) {
    return $p . " руб.";
}

$total = array_sum($prices);
$mostExpensive = max($prices);
$cheapest = min($prices);
$avg = round($total / count($prices));

echo "Всего товаров: " . count($names) . "<br>";
echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Самый дорогой товар: " . formatPrice($mostExpensive) . "<br>";
echo "Самый дешёвый товар: " . formatPrice($cheapest) . "<br>";
echo "Средняя цена: " . formatPrice($avg) . "<br><br>";

sort($names);
echo "Список товаров (по алфавиту): " . implode(", ", $names);
?>