<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <?php
   /*Você foi contratado para criar um script em PHP que calcula o preço final de um produto após a aplicação de um desconto.
      1. Crie uma variável chamada $precoProduto e atribua a ela o valor 150.00.
      2. Crie uma variável chamada $desconto e atribua a ela o valor 15.
      3. Utilize operadores aritméticos para calcular o valor do desconto (o percentual de desconto sobre o preço do produto).
      4. Utilize o operador de atribuição de subtração (-=) para aplicar o desconto e obter o $precoFinal.
      5. Utilize o operador de concatenação (.) para exibir na tela a seguinte frase, incluindo os valores calculados: "O valor original do produto é R$ 150.00. Com 15% de desconto, o preço final é R$ [valor do precoFinal].".*/

      $precoProduto = 15000.42;
      $desconto = 10;
      $precoFinal = $precoProduto;
      
      $precoFinal -= ($precoProduto * ($desconto / 100));
      echo "Com $desconto% de desconto, o preço final é R$ [".number_format($precoFinal, 2, ',', '.')."]";
   ?>
   
</body>
</html>