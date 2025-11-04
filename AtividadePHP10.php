<?php
echo "<h2>10. Verificação de Letra Inicial </h2>";

$nome = "Ana Paula"; 


echo "Nome original: $nome <br>";


$primeira_letra = substr($nome, 0, 1);


if ($primeira_letra === "A" || $primeira_letra === "a") {
    echo "O nome começa com a letra 'A'. <br>";
} else {
    echo "O nome NÃO começa com a letra 'A'. <br>";
}


$nome_maiusculo = strtoupper($nome);
echo "Nome em maiúsculas: $nome_maiusculo";
?>