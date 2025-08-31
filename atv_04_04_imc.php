<?php
/*
FUPQ em PHP Você foi contratado por uma startup de saúde para desenvolver uma funcionalidade básica de avaliação física que calcule o de um usuário.
O IMC é calculado pela fórmula:  IMC =PESO / ALTURA ²

O programa deve:
1. Solicitar o nome do usuário, peso (em kg) e altura (em metros);
2. Calcular o IMC;
3. Exibir o IMC e uma classificação de acordo com a tabela abaixo:

IMC    Classificação
Menor que 18.5    Abaixo do peso
18.5 a 24.9            Peso normal
25.0 a 29.9            Sobrepeso
30.0 a 34.9            Obesidade grau I
35.0 a 39.9            Obesidade grau II
40.0 ou mais         Obesidade grau III
*/
   if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $nome = $_POST['nome'];
      $peso = floatval($_POST['peso']);
      $altura = floatval($_POST['altura']);
   
      if ($altura <= 0) {
         echo "<h2>Erro: Altura deve ser maior que zero.</h2>";
         exit;
      }

      $imc = ($peso / ($altura * $altura));
      $classificacao = "";

      if ($imc < 18.5) {
         $classificacao = "Abaixo do peso";
      } elseif ($imc < 25) {
         $classificacao = "Peso normal";
      } elseif ($imc < 30) {
         $classificacao = "Sobrepeso";
      } elseif ($imc < 35) {
         $classificacao = "Obesidade grau I";
      } elseif ($imc < 40) {
         $classificacao = "Obesidade grau II";
      } else {
         $classificacao = "Obesidade grau III";
      }

      echo "<h1>$nome, seu IMC é: " . number_format($imc, 2) . " - Classificação: $classificacao</h1>";   
   }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Calculadora de IMC</title>
</head>
<body>
   <form action="" method="post">
      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" required><br><br>

      <label for="peso">Peso (kg):</label>
      <input type="text" id="peso" name="peso" required><br><br>

      <label for="altura">Altura (m):</label>
      <input type="text" id="altura" name="altura" required><br><br>

      <input type="submit" value="Calcular IMC">
   </form>
</body>
</html>