<?php
/*FUPQ liste separadamente todos os numeros de 1 a 100 que sejam:
* Pares;
* Impares;
* Primos; */
   echo "<h2>Números Pares de 1 a 100:</h2>";
   for ($i=1; $i <=100 ; $i++) { 
      if ($i%2==0){
         echo " $i |";
      }
   }
   echo "<br><br><br>";
   echo "<h2>Números Ímpares de 1 a 100:</h2>";
   for ($i=1; $i <=100 ; $i++) { 
      if ($i%2<>0){
         echo " $i |";
      }
   }
   echo "<br><br><br>";
   echo "<h2>Números Primos de 1 a 100:</h2>";
   for ($num=2; $num <=100 ; $num++) { 
      $ehPrimo = true;
      for ($div=2; $div <=sqrt($num) ; $div++) { 
         if ($num % $div == 0) {
            $ehPrimo = false;
            break;
         }
      }
      if ($ehPrimo) {
         echo " $num |";
      }
   }