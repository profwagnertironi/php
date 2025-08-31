<?php
   $conexao = null;
   include_once "conexao.php";

   // Captura os dados do formulário
   if (isset($_POST['nome']) && isset($_POST['email'])){
      $nome = $_POST['nome'];
      $email = $_POST['email'];

      $sql = "DELETE FROM usuario WHERE nome = '$nome'";
      $resultado = mysqli_query($conexao, $sql);
      if ($resultado){
         echo "<h1>Dados apagados com sucesso!!!</h1>";
      }
      else{
         echo "<h1>Erro ao atualizar os dados!!!</h1>";
      }
      
   }
   // Fecha a conexão
   mysqli_close($conexao);
   echo "<a href='index.php'>Retornar ao cadastro...</a>";

?>