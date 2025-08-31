<?php
/* FUPQ permita a entrada de dois numeros com precisão decimal e que o usuário possa selecionar a operação matemática a ser realizada e apresente o resultado da operação.

Operações a serem permitidas: soma, subtração, divisão e multiplicação.

Desafio extra: Aproveite para criar uma interface dinamica no HTML e fornece outras operações na sua calculadora bem como o histórico das últimas operações. */
   if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $num1 = floatval($_POST['num1']);
      $num2 = floatval($_POST['num2']);
      $operacao = $_POST['operacao']; // Opções: soma, subtracao, multiplicacao, divisao
   
      $resultado = 0;

      switch ($operacao) {
         case 'soma':
            $resultado = $num1 + $num2;
            break;
         case 'subtracao':
            $resultado = $num1 - $num2;
            break;
         case 'multiplicacao':
            $resultado = $num1 * $num2;
            break;
         case 'divisao':
            if ($num2 != 0) {
               $resultado = $num1 / $num2;
            } else {
               echo "<h2>Erro: Divisão por zero não é permitida.</h2>";
               exit;
            }
            break;
         default:
            echo "<h2>Operação inválida. Por favor, selecione uma operação válida.</h2>";
            exit;
      }

      echo "<h1>O resultado da operação de $operacao entre $num1 e $num2 é: $resultado</h1>";   
   }

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <form action="" method="post">
      <label for="num1">Número 1:</label>
      <input type="text" id="num1" name="num1" required><br><br>

      <label for="num2">Número 2:</label>
      <input type="text" id="num2" name="num2" required><br><br>

      <label for="operacao">Operação:</label>
      <select id="operacao" name="operacao" required>
         <option value="soma">Soma</option>
         <option value="subtracao">Subtração</option>
         <option value="multiplicacao">Multiplicação</option>
         <option value="divisao">Divisão</option>
      </select><br><br>

      <input type="submit" value="Calcular">
   </form>
</body>