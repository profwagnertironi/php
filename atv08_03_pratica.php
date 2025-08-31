<?php
/* Criem uma aplicação web que utiliza cookies em PHP para personalizar 
uma página da web com base nas preferências do usuário, como a 
escolha de um tema.
 Incluam as seguintes funcionalidades:
 ● página de preferências;
 ● armazenamento de cookies;
 ● personalização da página.
*/
   $cor_fundo = 'white';

   if ($_SERVER["REQUEST_METHOD"] === "POST"){
      $cor_fundo = $_POST['cor_fundo'];
      if(!isset($_COOKIE['cor_fundo'])){
         setcookie('cor_fundo', $cor_fundo, time() + (86400 * 30), "/");
      }
      //else{
        $cor_fundo_atual = $_COOKIE['cor_fundo'];
        echo "<h3>O atual valor é $cor_fundo_atual.</h3>"; 
        if ($cor_fundo!=$cor_fundo_atual){
            //$cor_fundo=$cor_fundo_atual;
            setcookie('cor_fundo', $cor_fundo, time() + (86400 * 30), "/");
            echo "<h3>O valor será alterado para $cor_fundo.</h3>"; 
        }
      //}
   }
?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Definir preferencias</title>
      <style>
         body{
            background-color: <?php echo $cor_fundo?>;
         }
      </style>
   </head>
   <body>
      <form action="" method="post">
         <h1>Definindo as preferências de página</h1>
         <h2>Selecione as cor de fundo</h2>
         <label for="cor_fundo">Escolha uma cor:</label>

         <select name="cor_fundo" id="cor_fundo">
            <option value="white">Branco</option>
            <option value="blue">Azul</option>
            <option value="yellow">Amarelo</option>
            <option value="green">Verde</option>
         </select>

         <button type="submit">ATUALIZAR</button>
         
      </form>
   </body> 
</html>