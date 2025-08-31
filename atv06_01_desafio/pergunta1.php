<?php
   $nome = isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '';
   if (empty($nome)) {
      header("Location: index.php");
      exit;
   }
   $acertos = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Quiz - Pergunta 1</title>
   </head>
   <body>
      <h1>Pergunta 1</h1>
      <p>Olá, <?php echo $nome; ?>!</p>
      <p>Qual a capital do Brasil?</p>
      <form action="pergunta2.php" method="post">
         <input type="radio" name="resposta1" value="a" required> Brasília<br>
         <input type="radio" name="resposta1" value="b"> Rio de Janeiro<br>
         <input type="radio" name="resposta1" value="c"> São Paulo<br>
         <!--Enviar os valores de nome e acertos para a próxima página-->
         <input type="hidden" name="nome" value="<?php echo $nome; ?>">
         <input type="hidden" name="acertos" value="<?php echo $acertos; ?>">
         <button type="submit">Próxima</button>
      </form>
   </body>
</html>