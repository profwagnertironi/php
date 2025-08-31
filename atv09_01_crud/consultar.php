<?php
   include_once "conexao.php";

   $sql = "SELECT * FROM usuario";
   $resultado = mysqli_query($conexao, $sql);
   while ($registro = mysqli_fetch_array($resultado)) {
      echo "Nome = ".$registro['nome']." | ";
      echo "Email = ".$registro['email']."<br>";
   }
?>