<?php
   $nome = isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '';
   $acertos = isset($_POST['acertos']) ? (int)$_POST['acertos'] : 0;

   if (empty($nome)) {
      header("Location: index.php");
      exit;
   }

   if (isset($_POST['resposta2']) && $_POST['resposta2'] === 'c') {
      $acertos++;
   }
?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Quiz - Pergunta 3</title>
   </head>
   <body>
      <h1>Pergunta 3</h1>
      <p>Olá, <?php echo $nome; ?>!</p>
      <p>Quem pintou o quadro "Mona Lisa"?</p>
      <form action="resultado.php" method="post">
         <input type="radio" name="resposta3" value="a" required> Vincent van Gogh<br>
         <input type="radio" name="resposta3" value="b"> Leonardo da Vinci<br>
         <input type="radio" name="resposta3" value="c"> Pablo Picasso<br>
         <!--Enviar os valores de nome e acertos para a próxima página-->
         <input type="hidden" name="nome" value="<?php echo $nome; ?>">
         <input type="hidden" name="acertos" value="<?php echo $acertos; ?>">
         <button type="submit">Ver Resultado</button>
      </form>
   </body>
</html>