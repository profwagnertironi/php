<?php
/*
Objetivo: Desenvolver uma calculadora simples em PHP que execute operações matemáticas básicas (soma, subtração, multiplicação e divisão) utilizando funções declaradas.

Ferramentas: Um editor de código online ou um ambiente local com XAMPP.

Instruções:
1. Crie um arquivo PHP (calculadora.php).
2. Defina quatro funções, uma para cada operação matemática: soma($num1, $num2), subtracao($num1, $num2), multiplicacao($num1, $num2) e divisao($num1, $num2). Cada função deve receber dois números como parâmetros e retornar o resultado da operação.
3. Crie um pequeno formulário HTML com dois campos de entrada para os números e botões de rádio para selecionar a operação.
4. No mesmo arquivo, utilize um bloco PHP para processar os dados do formulário ($_POST), chamar a função correspondente à operação selecionada e exibir o resultado na tela. Utilize a concatenação para exibir a mensagem do resultado de forma amigável ao usuário.
*/
   function soma($v1, $v2){
      return $v1 + $v2;
   }
   function subtracao($v1, $v2){
      return $v1 - $v2;
   }
   function multiplicacao($v1, $v2){
      return $v1 * $v2;
   }
   function divisao($v1, $v2){
      return $v1 / $v2;
   }
?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Calculadora com função</title>
   </head>
   <body>
      <pre>
         <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
               $resultado = "";
               $valor1 = $_POST['num1'];
               $valor2 = $_POST['num2'];
               $operacao = $_POST['operacao'];
               switch($operacao){
                  case '+':
                     $resultado = soma($valor1, $valor2);
                     break;
                  case '-':
                     $resultado = subtracao($valor1, $valor2);
                     break;
                  case '*':
                     $resultado = multiplicacao($valor1, $valor2);
                     break;
                  case '/':
                     $resultado = divisao($valor1, $valor2);
                     break;
                  case 'L':
                     $resultado = "";
                     break;
                  default:
                     $resultado = "";
                     echo "Operação não identificada";
                     break;
               }
            }
         ?>      

         <form action="" method="post">
            <label for="num1">Numero 1</label>
            <input type="text" name="num1" id="num1">
            <label for="num2">Numero 2</label>
            <input type="text" name="num2" id="num2">
            <button type="submit" name="operacao" value="+">+</button>
            <button type="submit" name="operacao" value="-">-</button>
            <button type="submit" name="operacao" value="/">/</button>
            <button type="submit" name="operacao" value="*">*</button>
            <button type="submit" name="operacao" value="L">Limpar</button> 
         </form>
         
         <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
               if ($resultado <> ""){
                  echo "<h1> O resultado da operação $resultado";
               }
            }
         ?>

      </pre>
      
   </body>
</html>