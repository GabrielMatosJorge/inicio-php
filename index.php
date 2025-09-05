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

echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos. </p>"

// o PHP permite injetar variaveis 
?>
<!-- Aqui vai Código HTML-->