<?php
/*Objetivo: Desenvolver um sistema de carrinho de compras usando sessões para gerenciar os itens adicionados pelo usuário. A ideia é simular a experiência de um e-commerce.

Crie os arquivos:
index.php: A página principal onde os produtos serão exibidos e onde o usuário poderá adicioná-los ao carrinho.
carrinho.php: A página que mostrará o conteúdo do carrinho (itens adicionados) e permitirá a remoção de produtos.
Configuração de Sessão (index.php e carrinho.php):
Em ambos os arquivos, adicione a função session_start() no topo, antes de qualquer saída HTML. Isso é crucial para que as sessões funcionem corretamente.
Lógica na index.php:
Crie um array de produtos (pode ser hardcoded) com informações como id, nome e preço. 
Exiba os produtos em uma lista ou tabela HTML. Para cada produto, adicione um botão "Adicionar ao Carrinho".
O botão "Adicionar ao Carrinho" deve ser um link que envia o id do produto para a própria index.php via GET. Exemplo: <a href="index.php?adicionar=1">Adicionar</a>.
No topo da index.php, antes do HTML, adicione uma lógica para verificar se o parâmetro adicionar foi enviado via GET. Se sim, adicione o produto ao array de sessão $_SESSION['carrinho'].
Verifique se a sessão $_SESSION['carrinho'] já existe. Se não, crie-a como um array vazio.
Lógica na carrinho.php:
No topo do arquivo, use a mesma lógica de session_start().
Verifique se o array de sessão $_SESSION['carrinho'] existe e não está vazio.
Se houver itens no carrinho, itere sobre o array e exiba o nome e preço de cada produto em uma lista ou tabela.
Adicione a opção de "Remover" um item do carrinho. O link para remover deve enviar o id do produto a ser removido (ex: carrinho.php?remover=1).
Crie a lógica para remover o item do array de sessão $_SESSION['carrinho'] quando o parâmetro remover for recebido via GET.
Adicionais (Desafio Extra):
Crie um contador no topo das páginas (index.php e carrinho.php) para mostrar o número de itens no carrinho (usando count($_SESSION['carrinho'])).
Adicione um botão "Limpar Carrinho" que, ao ser clicado, use a função session_destroy() ou session_unset() para remover todos os itens do carrinho e, em seguida, redirecione para a index.php.
Calcule e exiba o valor total dos produtos no carrinho.*/

   // inicia a sessão
   session_start();

   // Configuração dos produtos predefinidos
   $produtos = [
      1 => ['nome' => 'Tênis Esportivo', 'preco' => 150.00],
      2 => ['nome' => 'Camisa Polo', 'preco' => 75.50],
      3 => ['nome' => 'Calça Jeans', 'preco' => 120.00],
      4 => ['nome' => 'Relógio Digital', 'preco' => 250.00],
   ];

   // Inicializa o carrinho se ele não existir na sessão
   if (!isset($_SESSION['carrinho'])) {
      $_SESSION['carrinho'] = [];
   }

   // Lógica para adicionar item ao carrinho
   if (isset($_GET['adicionar'])) {
      $id_produto = (int)$_GET['adicionar'];
      if (isset($produtos[$id_produto])) {
         $_SESSION['carrinho'][] = $produtos[$id_produto];
      }
   }

   // Conta o número de itens no carrinho
   $total_itens_carrinho = count($_SESSION['carrinho']);

?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Loja Online</title>
      <link rel="stylesheet" href="style_index.css">
   </head>
   <body>
      <div class="container">
         <div class="header-carrinho">
            <h1>Produtos Disponíveis</h1>
            <div class="carrinho-info">
                  <a href="carrinho.php">Ver Carrinho</a>
                  <span><?php echo $total_itens_carrinho; ?></span>
            </div>
         </div>
         
         <div class="produtos-grid">
            <?php foreach ($produtos as $id => $produto): ?>
                  <div class="produto-item">
                     <h3><?php echo $produto['nome']; ?></h3>
                     <p>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                     <a href="index.php?adicionar=<?php echo $id; ?>">Adicionar ao Carrinho</a>
                  </div>
            <?php endforeach; ?>
         </div>
      </div>
   </body>
</html>