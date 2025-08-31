<?
/*
Objetivo: Criar um formulário para inserir, alterar, deletar e consultar os dados em um banco de dados MySQL, simulando uma página de registro.

1. Crie o Formulário (HTML):
Desenvolva um formulário HTML simples com campos para "Nome do Usuário" e "E-mail".
Criar as funcionalidades para cada operação do CRUD através de um arquivo PHP especifico.
2. Crie o Arquivo de Conexão (PHP):
Crie um arquivo chamado conexao.php.
Dentro dele, crie a conexão com o banco de dados usando mysqli_connect(). Você precisará dos dados do servidor, usuário, senha e nome do banco de dados.
3. Crie o Arquivo de Inserção (PHP):
Crie um arquivo chamado inserir.php.
Neste arquivo, inclua o conexao.php.
Use o método $_POST para obter os dados do formulário.
Crie uma variável para armazenar a query SQL de inserção.
Execute a query para inserir os dados na tabela do banco de dados.
Adicione uma mensagem de sucesso ou falha para o usuário.
4. Teste a Aplicação:
Execute a aplicação na plataforma online.
Preencha o formulário e clique em "Enviar".
Verifique no seu banco de dados (via phpMyAdmin ou interface da plataforma) se os dados foram inseridos corretamente.
5. Demais funcionalidades
Faça as funcionalidades para as demais operações do CRUD utilizando as ideias semelhando ao processo de inserir dados.
Não esqueça de elaborar uma interface HTML para apresentar os dados e realizar as tratativas de cada operação.
*/
   // inicia a sessão
   session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Cadastro de usuários</title>
   </head>
   <body>
      <form action="acao.php" method="post">
         <label for="nome">Nome:</label>
         <input type="text" id="nome" name="nome" required><br><br>
         
         <label for="email">E-mail:</label>
         <input type="email" id="email" name="email" required><br><br>
         
         <button type="submit" name="btn-inserir" id="btn-inserir">Inserir</button>
         <button type="submit" name="btn-alterar" id="btn-alterar">Alterar</button>
         <button type="submit" name="btn-excluir" id="btn-excluir">Excluir</button>
         <button type="submit" name="btn-consultar" id="btn-consultar">Consultar</button>
      </form>
   </body>
</html>