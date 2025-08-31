<!--
Objetivo: Praticar a declaração de variáveis e a atribuição de diferentes tipos de dados.

Instruções:
1. Acesse um editorde PHP, que você desejar.
2. Crie um novo arquivo PHP.
3. Crie as seguintes variáveis para representar um perfil de usuário:
Uma variável String para o seu nome completo.
Uma variável Integer para a sua idade.
Uma variável Float para a sua altura (em metros, ex: 1.75).
Uma variável Boolean para indicar se você é estudante do curso (por exemplo, true).
Uma variável Array para armazenar 3 dos seus hobbies favoritos.
4. Utilize o comando echo para exibir todas as informações do seu perfil na tela. A saída deve ser clara e legível, como "Olá, meu nome é... e tenho... anos.".
5. Desafio extra: Tente exibir um dos hobbies da sua lista usando o índice do Array.
-->

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Aula 02</title>
</head>
<body>
   <?php
      
      $nome = "Wagner";
      $idade = 43;
      $altura = 1.77;
      $valido = false;
      $hobby = array('Musica', 'Ler', 'Cozinhar');
      $matriculado = "Não";

      if ($valido==true){
         $matriculado = "Sim";
      }

      echo "Olá, meu nome é $nome e tenho $idade anos e $altura de altura.<br>
            Eu estou matriculado no curso $matriculado <br>
            Meus hobbies são: $hobby[0], $hobby[1] e $hobby[2]. ";

   ?>
</body>
</html>