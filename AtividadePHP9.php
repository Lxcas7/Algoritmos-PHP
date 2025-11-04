<?php
echo "<h2>9. Sistema de Login ";

$usuario_digitado = "admin";
$senha_digitada = "1234";


$usuario_correto = "admin";
$senha_correta = "1234";


if ($usuario_digitado === $usuario_correto && $senha_digitada === $senha_correta) {
    $mensagem = "Acesso Concedido";
    
   

    echo "<pre>";
    
    echo str_pad($mensagem, 100, " ", STR_PAD_BOTH); 
    
    echo "</pre>";

} else {
    echo "Acesso Negado. Usuário ou senha incorretos.";
}
?>