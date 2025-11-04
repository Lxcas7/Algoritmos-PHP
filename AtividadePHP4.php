<?php

echo "<h2>4. Verificação de Número Par ou Ímpar</h2>";
$n1 = $_GET['n1'];

$par = "par";
$impar = "impar";

$PAR = strtoupper($par);
$IMPAR = strtoupper($impar);


if ($n1 % 2 == 0){

    echo"O numero é ".$PAR;


}else{

    echo"O numero é ".$IMPAR;

}



?>