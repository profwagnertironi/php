<?php
   include_once "conexao.php";

   $action = $_POST['action'] ?? '';

   if ($action == 'inserir') {
      $nome = $_POST['nome'] ?? '';
      $email = $_POST['email'] ?? '';
      if ($nome && $email) {
         $sql = "INSERT INTO usuario (nome, email) VALUES ('$nome', '$email')";
         $res = mysqli_query($conexao, $sql);
         echo $res ? "<div class='alert alert-success'>Usuário inserido!</div>" : "<div class='alert alert-danger'>Erro ao inserir!</div>";
      }
   } elseif ($action == 'alterar') {
      $editNome = $_POST['editNome'] ?? '';
      $nome = $_POST['nome'] ?? '';
      $email = $_POST['email'] ?? '';
      if ($editNome && $nome && $email) {
         $sql = "UPDATE usuario SET nome='$nome', email='$email' WHERE nome='$editNome'";
         $res = mysqli_query($conexao, $sql);
         echo $res ? "<div class='alert alert-success'>Usuário alterado!</div>" : "<div class='alert alert-danger'>Erro ao alterar!</div>";
      }
   } elseif ($action == 'excluir') {
      $nome = $_POST['nome'] ?? '';
      if ($nome) {
         $sql = "DELETE FROM usuario WHERE nome='$nome'";
         $res = mysqli_query($conexao, $sql);
         echo $res ? "<div class='alert alert-success'>Usuário excluído!</div>" : "<div class='alert alert-danger'>Erro ao excluir!</div>";
      }
   }  elseif ($action == 'consultar') {
      $sql = "SELECT * FROM usuario";
      $res = mysqli_query($conexao, $sql);
      while ($row = mysqli_fetch_assoc($res)) {
         echo "<tr>
                  <td>{$row['nome']}</td>
                  <td>{$row['email']}</td>
                  <td>
                     <button class='btn btn-warning btn-sm' onclick=\"editUser('{$row['nome']}', '{$row['email']}')\">Editar</button>
                     <button class='btn btn-danger btn-sm' onclick=\"deleteUser('{$row['nome']}')\">Excluir</button>
                  </td>
               </tr>";
      }
   }
   
   mysqli_close($conexao);
?>