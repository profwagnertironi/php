<?php
/*
Sua missão é criar uma lógica para um gerenciador de tarefas simples. A tarefa só poderá ser concluída se ela estiver completa E se ela tiver sido atribuída a um usuário.

1. Crie uma variável booleana chamada $tarefaCompleta e atribua a ela o valor true.
2. Crie uma variável booleana chamada $tarefaAtribuida e atribua a ela o valor false.
3. Utilize o operador lógico && (E) para verificar se a $tarefaCompleta é true E a $tarefaAtribuida também é true.
4. Crie uma variável booleana chamada $tarefaPodeSerFinalizada para armazenar o resultado da sua operação lógica.
Utilize a concatenação para exibir na tela o resultado da operação, no seguinte formato: "A tarefa pode ser finalizada? [valor da variável $tarefaPodeSerFinalizada]".

Desafio Extra: Altere o valor de $tarefaAtribuida para true e observe como a saída do script muda.
*/
   $tarefaCompleta = true;
   $tarefaAtribuida = true;
   $tarefaPodeSerFinalizada = ($tarefaCompleta && $tarefaAtribuida);
   if ($tarefaPodeSerFinalizada) {  
      $tarefaPodeSerFinalizada = "Sim";
   } else {
      $tarefaPodeSerFinalizada = "Não";
   } 
   echo "A tarefa pode ser finalizada? " . $tarefaPodeSerFinalizada;

?>