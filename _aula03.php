<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>

   <?php
      // O código PHP fica no topo do arquivo, antes do HTML.

      // Verifica se o formulário foi enviado.
      // A superglobal $_SERVER['REQUEST_METHOD'] armazena o método HTTP da requisição (GET, POST, etc.).
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         // Se o método for POST, significa que o formulário foi submetido.
    
         // Pega o valor do campo 'nome' do formulário.
         // A superglobal $_POST armazena os dados enviados via método POST.
         $nome = $_POST['nome'];
         echo "<h1>Olá, " . htmlspecialchars($nome) . "!</h1>";
         echo "<p>Seja bem-vindo(a) ao mundo do PHP.</p>";
      }

   ?>

   <form action="" method="post">
      <label for="nome">Seu nome:</label>
      <input type="text" id="nome" name="nome" required>
      <input type="submit" value="Enviar">
   </form>
   
</body>
</html>