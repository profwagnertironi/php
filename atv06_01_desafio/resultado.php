<?php
   $nome = isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '';
   $acertos = isset($_POST['acertos']) ? (int)$_POST['acertos'] : 0;

   if (empty($nome)) {
      header("Location: index.php");
      exit;
   }

   if (isset($_POST['resposta3']) && $_POST['resposta3'] === 'b') {
      $acertos++;
   }
?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Quiz - Resultado</title>
   </head>
   <body>
      <h1>Resultado do Quiz</h1>
      <p>Olá, **<?php echo $nome; ?>**!</p>
      <p>Você acertou **<?php echo $acertos; ?>** de 3 perguntas.</p>
      <!--retorna para a primeira página-->
      <form action="index.php" method="get">
         <button type="submit">Recomeçar o Quiz</button>
      </form>
   </body>
</html>