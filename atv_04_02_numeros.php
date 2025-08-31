<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <?php
      /*Faça um programa em PHP que mostre todos os números 
      inteiros de 100 a 200 com incremento de dois em dois; */
      for ($i=100; $i <=200 ; $i+=2) { 
         echo " $i |";
      }
      echo "<br><br><br>";
      /*Faça um programa em PHP que apresente todos os valores 
         ímpares no intervalo de 500 a 1000. */
      for ($i=500; $i <=1000 ; $i++) { 
         if ($i%2<>0){
            echo " $i |";
         }
      }
   ?>
   
</body>
</html>