<!--
Você está desenvolvendo um sistema de acesso para um site de conteúdo restrito. O script deve verificar se a idade de um usuário é igual ou superior a 18 anos.

1. Crie uma variável chamada $idadeUsuario e atribua a ela um valor numérico (por exemplo, 17).
2. Crie uma variável chamada $idadeMinima e atribua a ela o valor 18.
3. Utilize um operador de comparação para verificar se a $idadeUsuario é maior ou igual à $idadeMinima. Armazene o resultado dessa comparação em uma variável booleana chamada $podeAcessar.
4. Utilize um operador de concatenação para exibir na tela a seguinte mensagem, informando o resultado da verificação: "A idade do usuário é de [valor da idadeUsuario] anos. É possível acessar o conteúdo? [valor da variável $podeAcessar]".

Observação: O PHP exibirá 1 para true e nada para false.
-->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
   </head>
   <body>
      <?php
         $idadeUsuario = 20;
         $idadeMinima = 18;
         $podeAcessar = ($idadeUsuario >= $idadeMinima);
         if ($podeAcessar) {
            $podeAcessar = "Sim";
         } else {
            $podeAcessar = "Não";
         }
         echo "A idade do usuário é de " . $idadeUsuario . " anos. <br>É possível acessar o conteúdo? " . $podeAcessar;
      ?>
      
   </body>
</html>