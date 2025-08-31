<?php
/* Objetivo: Criar e manipular arrays online

Crie um array associativo chamado $aluno com as chaves: nome, idade, curso.
Exiba todas as informações usando echo.
Crie um segundo array associativo $notas com as chaves: prova1, prova2, prova3.
Calcule a média e exiba no formato: "O aluno João, do curso de Web, obteve média X".
*/
$aluno = array(
   "nome" => "João",
   "idade" => 20,
   "curso" => "Web"
); 
$notas = array(
   "prova1" => 8.5,
   "prova2" => 8.0,
   "prova3" => 6.5
);

echo "Nome: " . $aluno["nome"] . "<br>";
echo "Idade: " . $aluno["idade"] . "<br>";      
echo "Curso: " . $aluno["curso"] . "<br><br>";

$media = ($notas["prova1"] + $notas["prova2"] + $notas["prova3"]) / 3;

echo "O aluno " . $aluno["nome"] . ", do curso de " . $aluno["curso"] . ", obteve média " . number_format($media, 2) . ".";

?>
