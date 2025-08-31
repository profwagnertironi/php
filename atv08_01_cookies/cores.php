<?php
/*Crie um sistema simples com dois arquivos: index.php e cores.php.
1. No arquivo index.php, crie uma página com botões ou links que, quando clicados, definam uma cor de fundo para a página.
Cada botão deve redirecionar para cores.php passando a cor como parâmetro na URL (ex: cores.php?cor=blue).
2. No arquivo cores.php, utilize a variável global $_GET para capturar o parâmetro de cor da URL.
Utilize a função setcookie() para salvar a cor em um cookie. O cookie deve ter um tempo de vida longo (ex: time() + (86400 * 30) para 30 dias).
Após salvar o cookie, redirecione o usuário de volta para a index.php.
3. No topo do arquivo index.php, verifique se o cookie de cor existe. Se sim, use um estilo CSS para definir a cor de fundo da página com base no valor do cookie. */

   $corFundo = 'white'; // Cor padrão

   //echo "Cor atual: ".$corFundo."<br>";
   //echo "Metodo: ".$_SERVER["REQUEST_METHOD"]."<br>";
   //echo "Cookie: ".$_COOKIE['cor']."<br>";
   //echo "Get: ".$_GET['cor']."<br>";

   // Verifica ocorreu a requisição GET
   if ($_SERVER["REQUEST_METHOD"] === "GET") {
      if (!isset($_COOKIE['cor'])) {      
         $corFundo = $_GET['cor'];
         setcookie('cor', $corFundo, time() + (86400 * 30), "/");
      } else {
         // Verifica se o cookie de cor existe
         if(isset($_GET['cor'])){      
            $corFundo = $_GET['cor'];
            if ($_COOKIE['cor'] != $corFundo){
               setcookie('cor', $corFundo, time() + (86400 * 30), "/");
            }
            else{
               $corFundo = $_COOKIE['cor'];
            }
         }
      }
   }
   header("Location: index.php");
?>
