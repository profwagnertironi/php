<?php
/*Título: Login Descomplicado

Objetivo: Criar uma página de login simples, utilizando formulário HTML e processamento PHP com o método POST.

Ambiente: Utilize um editor de código online com suporte a PHP, como o Replit.

Passo a passo:
1. Crie um arquivo chamado index.php. Este será o seu formulário de login.
2. Dentro de index.php, crie a estrutura HTML básica e um formulário com os seguintes campos:
Um campo de texto para o usuário.
Um campo de senha para a senha.
Defina o método do formulário como POST e a ação (action) como validar.php.
Adicione um botão de envio (<input type="submit">).
3. Crie um segundo arquivo chamado validar.php. Este arquivo irá processar os dados do formulário.
4. No arquivo validar.php, escreva o código PHP para:
Verificar se o método de requisição é POST.
Receber os valores dos campos usuário e senha usando a superglobal $_POST.
Utilizar uma estrutura condicional (if/else) para verificar se as informações digitadas correspondem a um usuário e senha pré-definidos (exemplo: usuário == "admin" e senha == "123").
Se a condição for verdadeira, exiba na tela uma mensagem de sucesso, como "Login realizado com sucesso! Bem-vindo, $_POST['usuario']!".
Se a condição for falsa, exiba uma mensagem de erro, como "Usuário ou senha incorretos!".

Desafio extra: Para que o usuário possa voltar para a tela de login em caso de erro, adicione um link <a href="index.php"> na página validar.php.*/

   if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $usuario = $_POST['usuario'];
      $senha = $_POST['senha'];
   
      $usuario_valido = "admin";
      $senha_valida = "123";

      if ($usuario === $usuario_valido && $senha === $senha_valida) {
         echo "<h1>Login realizado com sucesso! Bem-vindo, $usuario!</h1>";   
      } else {
         echo "<h2>Usuário ou senha incorretos!</h2>";
         echo '<a href="index.php">Voltar para a tela de login</a>';
      }
   } else {
      echo "<h2>Método de requisição inválido.</h2>";
      echo '<a href="index.php">Voltar para a tela de login</a>';
   } 
?>