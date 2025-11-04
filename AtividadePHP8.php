<?php
echo "<h2>8. Identificação de Dia da Semana </h2>";

$numero_dia = 4; 
$nome_dia = "";


switch ($numero_dia) {
    case 1:
        $nome_dia = "Domingo";
        break;
    case 2:
        $nome_dia = "Segunda-feira";
        break;
    case 3:
        $nome_dia = "Terça-feira";
        break;
    case 4:
        $nome_dia = "Quarta-feira";
        break;
    case 5:
        $nome_dia = "Quinta-feira";
        break;
    case 6:
        $nome_dia = "Sexta-feira";
        break;
    case 7:
        $nome_dia = "Sábado";
        break;
    default:
        $nome_dia = "Número inválido";
}

$nome_dia_minusculo = strtolower($nome_dia);

echo "O dia $numero_dia é: $nome_dia_minusculo";
?>