<?php
$fizzCount = 0;

for ($i = 1; $i <= 30; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        $val = "FizzBuzz";
    } elseif ($i % 3 == 0) {
        $val = "Fizz";
        $fizzCount++;
    } elseif ($i % 5 == 0) {
        $val = "Buzz";
    } else {
        $val = $i;
    }

    if ($i % 2 == 0) {
        $parity = "чётное";
    } else {
        $parity = "нечётное";
    }

    echo "$val ($parity, т.к. $i)<br>";
}

echo "<br>Всего Fizz выведено: $fizzCount";
?>
