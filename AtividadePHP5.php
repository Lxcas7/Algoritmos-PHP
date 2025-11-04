<?php
echo "<h2>5. Desconto de Produto</h2>";

$valor = 150.00;
$cupom = "PROMO10";
$final = $valor;

if ($cupom == "PROMO10") {
    $final = $valor * 0.90;
} elseif ($cupom == "PROMO20") {
    $final = $valor * 0.80;
}

echo "Valor final: R$ " . number_format($final, 2, ',', '.') . "\n";

?>