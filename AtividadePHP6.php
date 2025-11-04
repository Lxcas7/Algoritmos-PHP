<?php
echo "<h2>6. Classificação de Notas</h2>";

$nota = 8.9; 
$classificacao = "";


if ($nota >= 9 && $nota <= 10) {
    $classificacao = "Excelente";
} elseif ($nota >= 7) { 
    $classificacao = "Bom";
} elseif ($nota >= 5) { 
    $classificacao = "Regular";
} elseif ($nota >= 0) { 
    $classificacao = "Insuficiente";
} else {
    $classificacao = "Nota inválida";
}


$classificacao_maiuscula = strtoupper($classificacao);

echo "Nota: $nota <br>";
echo "Classificação: $classificacao_maiuscula";
?>