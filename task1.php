<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = $rub / $usdRate;
$usd *= 0.98;

$eur = $rub / $eurRate;
$eur *= 0.98;

echo "$rub руб. = " . round($usd, 2) . " долларов (с учётом комиссии)<br>";
echo "$rub руб. = " . round($eur, 2) . " евро (с учётом комиссии)<br>";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена";
}
?>
