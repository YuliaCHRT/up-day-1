<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;
$commission = 0.02;

$usdAmount = ($rub / $usdRate) * (1 - $commission);
$eurAmount = ($rub / $eurRate) * (1 - $commission);

echo number_format($rub, 0, '.', '') . " руб. = " . number_format($usdAmount, 2, '.', '') . " USD <br>";
echo number_format($rub, 0, '.', '') . " руб. = " . number_format($eurAmount, 2, '.', '') . " EUR";

if ($usdAmount < 100) {
    echo "<br>Сумма слишком мала для обмена";
}
?>