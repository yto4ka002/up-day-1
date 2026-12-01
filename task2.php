<?php
function formatPrice($p) {
    return $p . " руб.";
}

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";
$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

$total = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = round($total / count($prices));

echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Самый дорогой товар: " . formatPrice($maxPrice) . "<br>";
echo "Самый дешёвый товар: " . formatPrice($minPrice) . "<br>";
echo "Средняя цена: " . formatPrice($avgPrice) . "<br>";

sort($names);
echo "Товары по алфавиту: " . implode(", ", $names);
?>
