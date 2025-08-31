<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <?php
   /*
   FUPQ no PHP, que armazene o nome e as três notas de um aluno e apresente em tela a média dele e o nome, usando os elementos echo e ternário.
   */
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $nome = $_POST['nome'];
         $nota1 = floatval($_POST['nota1']);
         $nota2 = floatval($_POST['nota2']);
         $nota3 = floatval($_POST['nota3']);
         echo $nota1." - ".$nota2." - ".$nota3."<br>";
         $media = ($nota1+$nota2+$nota3)/3;
         echo "<h1>Olá, " . htmlspecialchars($nome) . "!</h1>";
         echo "<p>A média das notas foi de $media.</p>";
      }
   ?>

   <form action="" method="post">
      <label for="nome">Seu nome:</label>
      <input type="text" id="nome" name="nome" required><br><br>
      <label for="nota1">Informe a nota 01:</label>
      <input type="text" id="nota1" name="nota1" required><br><br>
      <label for="nota2">Informe a nota 02:</label>
      <input type="text" id="nota2" name="nota2" required><br><br>
      <label for="nota3">Informe a nota 03:</label>
      <input type="text" id="nota3" name="nota3" required><br><br>
      <input type="submit" value="Enviar">
   </form>
</body>
</html>