<?php
/*Objetivo: Criar um script PHP que, a partir da idade de um usuário, determine e exiba a sua faixa etária.

Passos:
Entre com os valores para o nome e outro para a idade.

Utilize a estrutura if, elseif e else para classificar a idade nas seguintes faixas:
if (idade <= 12): Criança
elseif (idade <= 18): Adolescente
elseif (idade <= 60): Adulto
else (idade > 60): Idoso

Exiba uma mensagem personalizada para o usuário. Exemplo: "Olá, [Nome do Usuário]! Sua classificação é: Adulto."

Dica: Lembre-se de verificar se o campo de idade foi preenchido. */
   $nome = "João";
   $idade = 90;
   $classificacao = "";
   if ($idade < 0) {
      echo "Idade inválida. Por favor, insira uma idade válida.";
      exit;
   }
   else{
      if ($idade <= 12) {
         $classificacao = "Criança";
      } elseif ($idade <= 18) {
         $classificacao = "Adolescente";
      } elseif ($idade <= 60) {
         $classificacao = "Adulto";
      } else {
         $classificacao = "Idoso";
      }
      echo "Olá, $nome! Sua classificação é: $classificacao.";
   }
?>