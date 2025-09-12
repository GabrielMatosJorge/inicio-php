<?php
// Aqui vai Código PHP

// Para criar variaveis usamos o $ junto com nome que queremos dar a variável 
// O PHP é fracamente tipado, não precisamos declarar um tipo.

$nome = "Gabriel";




echo "<h1 style= 'color:red;'>Olá, Mundo!</h1>";
echo "Nome:  " . $nome;  // o PONTO faz a concatenação(Junção) de textos e variáveis

// Para variaveis de números, só não colocar aspas.
$anoNascimento = 2005;
// Cálculos  no PHP funcionan a todas as linguagens de programação

$idade = 2025 - $anoNascimento;
echo "<br>Idade: " . $idade;

echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos. </p>";
 echo gettype($idade);

 echo "<br>";
// o PHP permite injetar variaveis 

var_dump($idade);
echo"<br>";
var_dump(is_float($idade)); // False
var_dump(is_int($idade)); // true
var_dump(is_string($idade)); // False

$numeroComoTexto = "1234";
$numeroConvertido = (float)$numeroComoTexto;

echo $numeroConvertido;
?>
<!-- Aqui vai Código HTML-->