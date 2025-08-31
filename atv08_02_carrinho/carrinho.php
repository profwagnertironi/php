<?php
   // inicia a sessão
   session_start();

   // Verifica a solicitação para remover item do carrinho
   if (isset($_GET['remover'])) {
      $id_remover = (int)$_GET['remover'];
      if (isset($_SESSION['carrinho'][$id_remover])) {
         unset($_SESSION['carrinho'][$id_remover]);
         // Reorganiza os índices do array
         $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
      }
   }

   // Verifica a solicitação para limpar o carrinho
   if (isset($_GET['limpar'])) {
      // Limpa a sessão
      session_unset();
      // Destroi a sessão
      session_destroy();
      header('Location: index.php');
      exit;
   }

   // Conta o número de itens no carrinho
   $total_itens_carrinho = 0;
   $total_valor_carrinho = 0;

   if (isset($_SESSION['carrinho'])) {
      $total_itens_carrinho = count($_SESSION['carrinho']);
      foreach ($_SESSION['carrinho'] as $item) {
         $total_valor_carrinho += $item['preco'];
      }
   }

?>

<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Meu Carrinho</title>
      <link rel="stylesheet" href="style_carrinho.css">
   </head>
   <body>
      <div class="container">
         <div class="header-carrinho">
               <h1>Meu Carrinho</h1>
               <div class="carrinho-info">
                  <span><?php echo $total_itens_carrinho; ?></span> itens no carrinho
               </div>
         </div>

         <?php if ($total_itens_carrinho > 0): ?>
               <ul class="lista-carrinho">
                  <?php foreach ($_SESSION['carrinho'] as $indice => $item): ?>
                     <li>
                           <div class="item-info">
                              <span><?php echo $item['nome']; ?></span>
                              <p>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
                           </div>
                           <a class="remover-link" href="carrinho.php?remover=<?php echo $indice; ?>">Remover</a>
                     </li>
                  <?php endforeach; ?>
               </ul>

               <div class="resumo-carrinho">
                  <p>Valor Total: R$ <?php echo number_format($total_valor_carrinho, 2, ',', '.'); ?></p>
               </div>
         <?php else: ?>
               <p class="carrinho-vazio">Seu carrinho está vazio.</p>
         <?php endif; ?>

         <div class="botoes-acao">
               <a href="index.php" class="btn-voltar">Continuar Comprando</a>
               <?php if ($total_itens_carrinho > 0): ?>
                  <a href="carrinho.php?limpar=1" class="btn-limpar">Limpar Carrinho</a>
               <?php endif; ?>
         </div>
      </div>
   </body>
</html>