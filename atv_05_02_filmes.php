<?php

/*FUPQ crie uma matriz que suporte todos os seus filmes e séries com os respectivos gêneros que você assistiu neste últimos 02 anos. Crie uma outra matriz onde selecione somente o gênero que mais predomina em sua lista. Você pode acrescentar titulos que você ainda não viu mas qua ainda vai assistir para deixar a lista mais elaborada. */
   $filmes = [
      ["titulo" => "A origem", "genero" => "Sci-Fi"],
      ["titulo" => "Batman - O cavaleiro das trevas", "genero" => "Action"],
      ["titulo" => "Interstellar", "genero" => "Sci-Fi"],
      ["titulo" => "Pulp Fiction - Tempo de violência", "genero" => "Crime"],
      ["titulo" => "The Matrix", "genero" => "Sci-Fi"],
      ["titulo" => "Forrest Gump - O contador de histórias", "genero" => "Drama"],
      ["titulo" => "A espera de um milagre", "genero" => "Drama"],
      ["titulo" => "O poderoso chefão I", "genero" => "Crime"],
      ["titulo" => "Os Vingadores", "genero" => "Action"],
      ["titulo" => "O Gladiator", "genero" => "Action"]
   ];
   $generos = [];
   foreach ($filmes as $filme) {
      $generos[] = $filme['genero'];
   }  
   $generos_unicos = array_unique($generos);
   $genero_mais_frequente = "";  
   $frequencia_maxima = 0;
   foreach ($generos_unicos as $genero) {
      $frequencia_atual = array_count_values($generos)[$genero];
      if ($frequencia_atual > $frequencia_maxima) {
         $frequencia_maxima = $frequencia_atual;
         $genero_mais_frequente = $genero;
      }
   }  
   $filmes_genero_mais_frequente = [];
   foreach ($filmes as $filme) {
      if ($filme['genero'] === $genero_mais_frequente) {
         $filmes_genero_mais_frequente[] = $filme;
      }
   }

   echo "<h2>Gênero que mais predomina: $genero_mais_frequente</h2>";
   echo "<h3>Filmes deste gênero:</h3>";
   echo "<ul>";
      foreach ($filmes_genero_mais_frequente as $filme) {
         echo "<li>" . $filme['titulo'] . "</li>";
      }
   echo "</ul>";
?>
