<?php

$n1 = $_POST['Num1'];
$n2 = $_POST['Num2'];
$n3 = $_POST['Num3'];
$n4 = $_POST['Num4'];

$sum = $n1 + $n2;
$diff = $n4 - $n3;
$prod = $n1 * $n3;
$qua = $n2 / $n3;
$ave = ($n1 + $n2 + $n3 + $n4 ) / 4;

echo "The sum of $n1 and $n2 is $sum <br>";
echo "The Difference of $n4 and $n3 is $diff <br>";
echo "The Product of $n1 and $n3 is $prod <br>";
echo "The Quotion of $n2 and $n3 is $qua <br>";
echo "<br>The Average of $n1, $n2, $n3 and $n4 is $ave <br>;
?>