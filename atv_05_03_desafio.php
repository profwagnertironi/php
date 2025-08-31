<?php
/*
1) Criar um array: criar um array chamado números e que contenha uma lista de números inteiros, por exemplo [10, 20, 30, 40, 50].
2) Manusear o array: os grupos devem realizar as seguintes operações com o array:
a) adicionar um número no final do array;
b) remover o segundo elemento do array;
c) encontrar o índice de um número escolhido;
d) inverter a ordem dos elementos do array.
3) Iteração:  percorrer o array e imprimir cada elemento no console.
 */
   $numeros = [10, 20, 30, 40, 50];
   array_push($numeros, 60); // Adiciona 60 no final do array
   unset($numeros[1]); // Remove o segundo elemento (índice 1)
   $indice = array_search(30, $numeros); // Encontra o índice do número 30
   $numeros = array_values($numeros); // Reindexa o array após remoção
   $numeros = array_reverse($numeros); // Inverte a ordem dos elementos
   foreach ($numeros as $numero) {
      echo $numero . "<br>";
   }     
   echo "<br>Índice do número 30: " . $indice;
?>