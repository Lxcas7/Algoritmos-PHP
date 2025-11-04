<?php

// 1. Crie um script que exiba "Hello, World!".
echo "<b>Exercício 1:</b><br>";
echo "Hello, World!";
echo "<hr>";

// 2. Exiba Hello World usando print em vez de echo.
echo "<b>Exercício 2:</b><br>";
print "Hello, World!";
echo "<hr>";

// 3. Exiba Hello World concatenando duas strings separadas em variáveis.
echo "<b>Exercício 3:</b><br>";
$hello = "Hello";
$world = "World";
print ($hello . " " . $world);
echo "<hr>"; 

// 4. Crie uma variável $nome e exiba "Olá, [nome]!".
echo "<b>Exercício 4:</b><br>";
$nome_ex4 = "Nome"; 
print ("Olá, " . $nome_ex4 . "!"); 
echo "<hr>"; 

// 5. Crie variáveis $idade e $altura e exiba: "Tenho [idade] anos e [altura] m de altura."
echo "<b>Exercício 5:</b><br>";
$idade = 21;
$altura = 1.80;
print ("Tenho " . $idade . " anos e " . $altura . " m de altura.");
echo "<hr>"; 

// 6. Altere os valores de $nome, $idade e $altura e exiba novamente.
echo "<b>Exercício 6:</b><br>";
$idade = 21 + 2;
$nome = "Carol"; 
$altura = 1.70;
print ("Olá, " . $nome);
print ("<br>Tenho " . $idade . " anos e " . $altura . " m de altura.");
echo "<hr>"; 

// 7. Crie uma variável $cidade e exiba uma frase usando $nome e $cidade.
echo "<b>Exercício 7:</b><br>";
$cidade = "Ibirité";
print ($nome . " mora em " . $cidade . "."); 
echo "<hr>"; 

// 8. Use echo para exibir a soma de 10 + 5.
echo "<b>Exercício 8:</b><br>";
$soma = 10 + 5;
echo "Soma de 10 + 5 = " . $soma; 
echo "<hr>"; 

// 9. Use print para exibir a multiplicação de 7 * 3.
echo "<b>Exercício 9:</b><br>";
$multi = 7 * 3;
print ("Multiplicação de 7 X 3 = " . $multi); 
echo "<hr>";

// 10. Exiba uma frase usando echo e concatenação de variáveis.
echo "<b>Exercício 10:</b><br>";

$produto_ex10 = "Leite"; 
echo $nome . " comprou " . $produto_ex10 . ".";
echo "<hr>";

// 11. Crie uma variável inteira $numero e exiba seu valor.
echo "<b>Exercício 11:</b><br>";
print ("Inteiro<br>"); 
$numero = 1;
var_dump($numero); 
echo "<br>"; 

// 12. Crie uma variável float $preco e exiba seu valor.
echo "<b>Exercício 12:</b><br>";
print ("Float<br>");
$preco = 1.90;
var_dump($preco);
echo "<br>";

// 13. Crie uma variável string $produto e exiba seu valor.
echo "<b>Exercício 13:</b><br>";
print ("String<br>");
$produto = "Leite";
var_dump($produto);
echo "<br>"; 

// 14. Crie uma variável booleana $ativo e exiba "Ativo" ou "Inativo" conforme o valor.
echo "<b>Exercício 14 :</b><br>";
print ("Booleano<br>");
$ativo = True;

if ($ativo == True) {
    echo "Status: Ativo";
} else {
    echo "Status: Inativo";
}
echo "<br>"; 

// 15. Crie uma variável null e exiba seu tipo usando gettype().
echo "<b>Exercício 15 :</b><br>";
print ("<br>NULL<br>");
$null = null;

echo "Tipo da variável: " . gettype($null); 
echo "<br>"; 

echo "<hr>";

// 16. Use a função strlen() para mostrar a quantidade de caracteres de uma string. 
echo "<b>Exercício 16 : </b><br>";

$nomeSTR = "Carlos";

echo "String: ".$nomeSTR."<br>" ;

$qtdCharNome = strlen($nomeSTR);

echo "Quandidade de Char: ".$qtdCharNome;

echo "<hr>";

//17. Use strtoupper() para mostrar uma string em maiúsculas. 
echo "<b>Exercício 17: </b><br> ";
$upper = strtoupper($nomeSTR);
echo "Tudo em maiusculo: ".$upper;

echo "<hr>";

//18. Use strtolower() para mostrar uma string em minúsculas. 
echo "<b>Exercício 18: </b><br> ";
$upper = strtolower($nomeSTR);
echo "Tudo em minusculo: ".$upper;

echo "<hr>";
//19. Use round() para arredondar um número decimal. 
echo "<b>Exercício 19:</b><br> ";
$decimal = 1.55;
echo "Numero: ".$decimal."<br>";
$arredondado = round($decimal);
echo "Arredondado: ".$arredondado;
echo "<hr>";
// 20. Use abs() para exibir o valor absoluto de um número negativo. 
echo "<b>Exercício 20:</b><br> ";
$num = -1;
echo"Numero: ".$num."<br>";
$abst = abs($num);
echo"Absoluto: ".$abst;


// 21. Concatene duas strings $nome e $sobrenome e exiba o nome completo. 
echo "<hr>";
echo "<b>Exercício 21:</b><br> ";
$nome = "Carlos";
$sobrenome = "Lucas";

echo "Nome: ".$nome;
echo "<br>Sobrenome : ".$sobrenome;
echo "<br>Nome Completo: ".$nome." ".$sobrenome; 



echo "<hr>";
echo "<b>Exercício 22:</b><br> ";
// 22. Crie uma frase usando concatenção de string e variável inteira, ex: "Tenho X anos". 
$idade_ex22 = 30;
echo "Tenho " . $idade_ex22 . " anos.";

echo "<hr>";
echo "<b>Exercício 23:</b><br> ";
// 23. Concatene strings e números em uma frase, ex: "O produto X custa R$Y".
$produto_ex23 = "Café";
$preco_ex23 = 15.50;
echo "O produto " . $produto_ex23 . " custa R$" . $preco_ex23 . ".";


echo "<hr>";
echo "<b>Exercício 24:</b><br> ";
// 24. Crie três variáveis de string e faça uma frase concatenando todas.
$p1 = "O PHP";
$p2 = "é uma linguagem";
$p3 = "de script.";
echo $p1 . " " . $p2 . " " . $p3;


echo "<hr>";
echo "<b>Exercício 25:</b><br> ";
//25. Crie uma variável string "15" e transforme em inteiro usando (int). 
$string_num = "15";
$int_num = (int)$string_num;
echo "String original: ";
var_dump($string_num);
echo "<br>Valor convertido para inteiro: ";
var_dump($int_num);


echo "<hr>";
echo "<b>Exercício 26:</b><br> ";
//26. Crie uma variável float 10.75 e converta para inteiro. 
$float_num = 10.75;
$int_convertido = (int)$float_num;
echo "Float original: " . $float_num;
echo "<br>Convertido para inteiro: " . $int_convertido;

echo "<hr>";
echo "<b>Exercício 27:</b><br> ";
//27. Crie uma variável inteira 20 e converta para string. 
$int_original = 20;
$string_convertida = (string)$int_original;
echo "Inteiro original: ";
var_dump($int_original);
echo "<br>Convertido para string: ";
var_dump($string_convertida);

echo "<hr>";
echo "<b>Exercício 28:</b><br> ";
//28. Crie uma variável string "3.14" e converta para float. 
$string_pi = "3.14";
$float_pi = (float)$string_pi;
echo "String original: ";
var_dump($string_pi);
echo "<br>Convertido para float: ";
var_dump($float_pi);

echo "<hr>";
echo "<b>Exercício 29:</b><br> ";

//29. Crie uma variável booleana true e converta para inteiro. 
$bool_true = true;
$int_bool = (int)$bool_true;
echo "Booleano original: ";
var_dump($bool_true);
echo "<br>Convertido para inteiro: ";
var_dump($int_bool);

echo "<hr>";
echo "<b>Exercício 30:</b><br> ";

//30. Crie uma variável string "123abc" e transforme em inteiro, exibindo o resultado. 
$string_mista = "123abc";
$int_misto = (int)$string_mista;
echo "String original: " . $string_mista;
echo "<br>Convertido para inteiro: " . $int_misto;

?>