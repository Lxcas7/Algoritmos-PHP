<?php

echo "<h2>3. Comparação de Dois Números</h2>";
$n1 = $_GET['n1'];
$n2 = $_GET['n2'];

$n1FMT = number_format($n1,2);
$n2FMT = number_format($n2,2);

if ($n1 > $n2){
    echo "O numero : ".$n1FMT." é maior que o ".$n2FMT;
}else {
     echo "O numero : ".$n2FMT. " é maior que o ".$n1FMT;
}





?>