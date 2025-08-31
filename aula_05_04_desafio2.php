<?php
/*
Armazenar 10 valores aleatórios de 1 a 100 em um array (rand(1, 100)).
Ordenar e apresentar o vetor em ordem crescente e decrescente, sem utilizar as rotinas do array
*/

$lista = [];
for ($i=0; $i < 10 ; $i++) { 
   array_push($lista, rand(1, 100));
}

echo 'Lista inicial<br>';
for ($i=0; $i < count($lista); $i++) { 
   echo $lista[$i].' | ';
}

//$aux = $lista[0];
$menor = 0;
$teve_troca = true;

while ($teve_troca) {
$teve_troca = false;
for ($i=1; $i < count($lista); $i++) { 
   if ($lista[$i] < $lista[$i-1]){            
      $menor = $lista[$i];
      $lista[$i] = $lista[$i-1];
      $lista[$i-1] = $menor;
      $teve_troca = true;
      $i = count($lista);
   }
}
}

echo '<br>Lista ordenada crescente<br>';
for ($i=0; $i < count($lista); $i++) { 
   echo $lista[$i].' | ';
}

echo '<br>Lista ordenada decrescente<br>';
for ($i=count($lista)-1; $i >= 0 ; $i--) { 
   echo $lista[$i].' | ';
}  
?>