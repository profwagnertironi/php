<?php
   $nome = isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '';
   $acertos = isset($_POST['acertos']) ? (int)$_POST['acertos'] : 0;

   if (empty($nome)) {
      header("Location: index.php");
      exit;
   }

   if (isset($_POST['resposta1']) && $_POST['resposta1'] === 'a') {
      $acertos++;
   }
?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Quiz - Pergunta 2</title>
   </head>
   <body>
      <h1>Pergunta 2</h1>
      <p>Olá, <?php echo $nome; ?>!</p>
      <p>Quantos estados tem o Brasil?</p>
      <form action="pergunta3.php" method="post">
         <input type="radio" name="resposta2" value="a" required> 25<br>
         <input type="radio" name="resposta2" value="b"> 26<br>
         <input type="radio" name="resposta2" value="c"> 27<br>
         <!--Enviar os valores de nome e acertos para a próxima página-->
         <input type="hidden" name="nome" value="<?php echo $nome; ?>">
         <input type="hidden" name="acertos" value="<?php echo $acertos; ?>">
         <button type="submit">Próxima</button>
      </form>
   </body>
</html>