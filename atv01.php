<!-- 
Objetivo: Praticar os conceitos iniciais do PHP para simular uma resposta de servidor, baseado em um código de status HTTP.

Cenário: Você está criando a "central de reclamações" do seu Back-End. O objetivo é que, ao receber um código de status HTTP, o seu script PHP retorne uma mensagem humanizada e divertida, como se estivesse "explicando o que aconteceu" para o usuário.

Instruções:
Crie um script PHP que declare uma variável chamada $httpStatusCode.
Atribua a essa variável um valor numérico que represente um código de status HTTP (ex: 200, 404, 500).
Crie uma estrutura condicional (if, else if, else) para verificar o valor de $httpStatusCode.

Dentro de cada condição, utilize o comando echo para imprimir uma mensagem divertida. Por exemplo:
Se $httpStatusCode for 200: echo "Sucesso! Pode comemorar! Tudo funcionou como deveria."
Se $httpStatusCode for 404: echo "Vish... Parece que a página que você procurava tirou férias. Tente outro caminho!"
Se $httpStatusCode for 500: echo "Socorro! Aconteceu um bug misterioso e o servidor está em pânico. Volte mais tarde!"

Se o código de status não for nenhum dos anteriores, exiba uma mensagem genérica, como: echo "Algo aconteceu, mas não sabemos o quê. Fique ligado nos próximos capítulos!"
-->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Nosso primeiro codigo em PHP</title>
   </head>
   <body>
      <?php

         $httpStatusCode = 200;
         if ($httpStatusCode == 200 ) {
            echo "Sucesso! Pode comemorar! Tudo funcionou como deveria";
         } elseif($httpStatusCode == 404 ) {
            echo "Vish... Parece que a página que você procurava tirou férias. Tente outro caminho!";
         } elseif($httpStatusCode == 500 ) {
            echo "Socorro! Aconteceu um bug misterioso e o servidor está em pânico. Volte mais tarde!";
         } else{
            echo "Algo aconteceu, mas não sabemos o quê. Fique ligado nos próximos capítulos!";
         }
         
      ?>
   </body>
</html>