<?php
/*Crie um sistema simples com dois arquivos: index.php e cores.php.
1. No arquivo index.php, crie uma página com botões ou links que, quando clicados, definam uma cor de fundo para a página.
Cada botão deve redirecionar para cores.php passando a cor como parâmetro na URL (ex: cores.php?cor=blue).
2. No arquivo cores.php, utilize a variável global $_GET para capturar o parâmetro de cor da URL.
Utilize a função setcookie() para salvar a cor em um cookie. O cookie deve ter um tempo de vida longo (ex: time() + (86400 * 30) para 30 dias).
Após salvar o cookie, redirecione o usuário de volta para a index.php.
3. No topo do arquivo index.php, verifique se o cookie de cor existe. Se sim, use um estilo CSS para definir a cor de fundo da página com base no valor do cookie. */

   $corFundo = 'white'; // Cor padrão

   // Verifica ocorreu a requisição GET
   if ($_SERVER["REQUEST_METHOD"] === "GET") {
      if (isset($_COOKIE['cor'])) {      
         $corFundo = $_COOKIE['cor'];
      }
   }
?>

<!DOCTYPE html>
<html lang="pt-BR">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Escolha de Cor de Fundo</title>
      <style>
         body {
               background-color: <?php echo htmlspecialchars($corFundo); ?>;
               color: #000;
               font-family: Arial, sans-serif;
               text-align: center;
               padding: 50px;
         }
         .color-button {
               display: inline-block;
               margin: 10px;
               padding: 15px 25px;
               font-size: 16px;
               cursor: pointer;
               border: none;
               border-radius: 5px;
               color: #fff;
         }
         .white { background-color: white; color: #000;  }
         .blue { background-color: blue; }
         .red { background-color: red; }
         .green { background-color: green; }
         .yellow { background-color: yellow; color: #000; }
      </style> 
   </head>
   <body>
      <h1>Escolha a Cor de Fundo</h1>
      <a href="cores.php?cor=white" class="color-button white">Branco</a>
      <a href="cores.php?cor=blue" class="color-button blue">Azul</a>
      <a href="cores.php?cor=red" class="color-button red">Vermelho</a>
      <a href="cores.php?cor=green" class="color-button green">Verde</a>
      <a href="cores.php?cor=yellow" class="color-button yellow">Amarelo</a>
   </body>
</html>  