<?php
/*Objetivo: Simular um sistema de busca de produtos em um e-commerce, utilizando formulário HTML e processamento PHP com o método GET.

Ambiente: Utilize um editor de código online com suporte a PHP, como o Replit.

Passo a passo:
1. Crie um arquivo chamado produtos.php. Este arquivo irá exibir o formulário de busca e os resultados.
2. Dentro de produtos.php, crie a estrutura HTML básica e um formulário com os seguintes campos:
Um campo de texto para o termo de busca (<input type="text" name="termo">).
Um botão de envio (<input type="submit">).
Defina o método do formulário como GET e a ação (action) como a própria página, produtos.php.
3. No mesmo arquivo produtos.php, abaixo do formulário, escreva o código PHP para:
Verificar se a superglobal $_GET['termo'] existe.
Se existir, armazene o valor do termo de busca em uma variável.
Crie um array de produtos ($produtos) com alguns itens de exemplo (ex: "Teclado Mecânico", "Mouse Gamer", "Monitor Ultrawide").
Percorra o array de produtos utilizando um loop (foreach).
Dentro do loop, use a função stripos() para verificar se o termo de busca está presente em algum dos produtos.
Se encontrar o termo, imprima o nome do produto em uma lista ou parágrafo.
Se a superglobal $_GET['termo'] não existir (ou seja, quando a página é acessada pela primeira vez), exiba todos os produtos do array.

Desafio extra: Adicione um link para a busca de um produto específico. Por exemplo, produtos.php?termo=mouse. Explique como o link é gerado e como ele já carrega o parâmetro para a busca, demonstrando a natureza do método GET. */

?>
<!DOCTYPE html>
<html lang="pt-BR">
   <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busca de Produtos</title>
      <link rel="stylesheet" href="style.css">
   </head>
   <body>   
      <h1>Busca de Produtos</h1>
      <form method="GET" action="index.php">
         <input type="text" name="termo" placeholder="Digite o termo de busca">
         <input type="submit" value="Buscar">
      </form>
   
      <h2>Resultados da Busca:</h2>
      <div class="resultados">

      <?php
         // Array de produtos
         $produtos = ["Teclado Mecânico", "Mouse Gamer", "Monitor Ultrawide", "Cadeira Gamer", "Headset", "Webcam HD"];
      
         // Verifica se o termo de busca foi enviado
         if (isset($_GET['termo'])) {
            $termo = $_GET['termo'];
            $encontrado = false;
      
            // Percorre o array de produtos
            foreach ($produtos as $produto) {
                  // Verifica se o termo está presente no nome do produto (case-insensitive)
                  if (stripos($produto, $termo) !== false) {
                     echo "<p>$produto</p>";
                     $encontrado = true;
                  }
            }
      
            // Se nenhum produto foi encontrado
            if (!$encontrado) {
                  echo "<p>Nenhum produto encontrado para '$termo'.</p>";
            }
         } else {
            // Exibe todos os produtos se nenhum termo foi buscado
            foreach ($produtos as $produto) {
                  echo "<p>$produto</p>";
            }
         }
      ?>
      </div>
   
      <h2>Busca Rápida:</h2>
      <p>Clique nos links abaixo para buscar produtos específicos:</p>
      <ul>
         <li><a href="index.php?termo=mouse">Buscar por "mouse"</a></li>
         <li><a href="index.php?termo=teclado">Buscar por "teclado"</a></li>
         <li><a href="index.php?termo=monitor">Buscar por "monitor"</a></li>
         <li><a href="index.php">Limpar as buscas</a></li>
      </ul> 
      <p>Esses links já carregam o parâmetro "termo" na URL, demonstrando como o método GET funciona.</p>
   </body>
</html>