<!--
1. Faça um quiz usando PHP que:
 ○ na primeira tela, receba o nome do participante;
 ○ faça três perguntas em sequência usando páginas diferentes;
 ○ na quarta  página exiba o resultado com a quantidade de acertos do participante juntamente com um botão para zerar o resultado e voltar ao início.
-->
<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Quiz - Início</title>
   </head>
   <body>
      <h1>Bem-vindo ao Quiz!</h1>
      <p>Insira seu nome para começar.</p>
      <form action="pergunta1.php" method="post">
         <label for="nome">Nome:</label>
         <input type="text" id="nome" name="nome" required>
         <button type="submit">Iniciar Quiz</button>
      </form>
   </body>
</html>