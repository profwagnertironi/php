<?php
/*
create DATABASE aula09_crud;
use aula09_crud;
create table usuario (nome varchar(30), email varchar(80))
*/
   $servidor = 'localhost';
   $login = 'root';
   $senha = '';
   $banco = 'aula09_crud';
   $conexao = null;

   try {
      $conexao = mysqli_connect($servidor, $login, $senha, $banco);
   }catch (Exception $e) {
      echo "Erro: " . $e->getMessage();
   }
   //$conexao = mysqli_connect($servidor, $login, $senha, $banco);

   if (!$conexao){
      die("<h1>Não foi possivel conecta no banco</h1>".mysqli_connect_error());
   }
   /*else{
      echo "<h1>Conexão realizada com sucesso</h1>";
   }*/

?>