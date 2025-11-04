<?php
echo "<h2>7. Conversão de Temperatura </h2>";

$celsius = 25;


$fahrenheit = ($celsius * 9/5) + 32;


$fahrenheit_arredondado = round($fahrenheit);

echo "$celsius °C equivalem a $fahrenheit_arredondado °F.";
?>