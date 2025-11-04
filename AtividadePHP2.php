<?php

echo "<h2>2. Identificação de Maioridade </h2>";
$idade = $_GET['idade'];

if ($idade >= 18){
    echo "Permitido";
    
}else {
    echo "Negado";
}


?>