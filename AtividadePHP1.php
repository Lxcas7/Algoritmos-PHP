<?php

echo "<h2>1. Sistema de Aprovação de Alunos</h2>";
$nota = $_GET['nota'];

if ($nota < 5){
    echo "Aluno Reprovado";
} elseif ($nota >= 5 && $nota < 7){
    echo "Aluno de recuperação";
}else {
    echo "Aluno aprovado";
}

?>