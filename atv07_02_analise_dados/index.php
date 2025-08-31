<?php
/*Desafio: Crie uma função que analise uma lista de dados de alunos e retorne informações úteis, como a quantidade de alunos aprovados e reprovados.

Instruções:
1. Crie uma array chamada $alunos que contenha, para cada aluno, um nome e uma nota. Por exemplo:
$alunos = [
    ['nome' => 'João', 'nota' => 7.5],
    ['nome' => 'Maria', 'nota' => 4.0],
    ['nome' => 'Pedro', 'nota' => 9.0],
    ['nome' => 'Ana', 'nota' => 6.0],
    ['nome' => 'Carlos', 'nota' => 5.5]
];

1. Crie uma função para inserir o nome e a nota do aluno no array. Verifique se o aluno já não tem uma nota lançada;
2. Crie uma função para remover o registro do aluno. Caso o nome informado não exista no array, informe ao operador. Caso localize o aluno, apague o registro;
3. Crie uma função para alterar a nota de uma aluno. Caso o nome informado não exista no array, informe ao operador. Caso localize o aluno, faça a atualização da nota;
4. Crie uma função para consultar a nota de um aluno. Caso o nome informado não exista no array, informe ao operador. Caso localize o aluno, apresente a nota do aluno nota e informe se o aluno foi aprovado ou não (notaMinima para aprovação >= 6.0).;
5. crie uma função que liste a nota de todos os alunos
Percorra a array de alunos usando um loop (foreach).
Utilize uma estrutura condicional (if/else) para verificar se a nota de cada aluno é maior ou igual à nota mínima.
Use contadores para somar a quantidade de alunos aprovados e reprovados.
A função deve retornar uma array com os totais de aprovados e reprovados.
Chame a função com a array $alunos e imprima na tela o resultado de forma clara, como: "Total de alunos aprovados: X" e "Total de alunos reprovados: Y".
Liste todos os alunos com as respectivas notas;*/
   // Inicialização dos array de alunos
   $alunos = [
      ['nome' => 'João', 'nota' => 7.5],
      ['nome' => 'Maria', 'nota' => 4.0],
      ['nome' => 'Pedro', 'nota' => 9.0],
      ['nome' => 'Ana', 'nota' => 6.0],
      ['nome' => 'Carlos', 'nota' => 5.5]
   ];

   function inserirAluno(&$alunos, $nome, $nota) {
      echo "<h2>Inserir Aluno:</h2>";
      foreach ($alunos as $aluno) {
         if ($aluno['nome'] === $nome) {
               echo "<h3>Aluno $nome já possui uma nota lançada.</h3>";
               return;
         }
      }
      // insere novo aluno no final do array
      $alunos[] = ['nome' => $nome, 'nota' => $nota];
      echo "<h3>Aluno $nome inserido com nota $nota.</h3>";
   }

   function removerAluno(&$alunos, $nome) {
      echo "<h2>Remover Aluno:</h2>";
      foreach ($alunos as $index => $aluno) {
         if ($aluno['nome'] === $nome) {
               unset($alunos[$index]);
               echo "<h3>Aluno $nome removido.</h3>";
               return;
         }
      }
      echo "<h3>Aluno $nome não encontrado.</h3>";
   }

   function alterarNota(&$alunos, $nome, $novaNota) {
      echo "<h2>Alterar o Aluno:</h2>";
      foreach ($alunos as &$aluno) {
         if ($aluno['nome'] === $nome) {
               $aluno['nota'] = $novaNota;
               echo "<h3>Nota do aluno $nome alterada para $novaNota.</h3>";
               return;
         }
      }
      echo "<h3>Aluno $nome não encontrado.</h3>";
   }

   function consultarNota($alunos, $nome) {
      echo "<h2>Consultar o Alunos:</h2>";
      foreach ($alunos as $aluno) {
         if ($aluno['nome'] === $nome) {
               $status = $aluno['nota'] >= 6.0 ? "aprovado" : "reprovado";
               echo "<h3>Aluno: $nome, Nota: {$aluno['nota']}, Status: $status.</h3>";
               return;
         }
      }
      echo "<h3>Aluno $nome não encontrado.</h3>";
   }

   function listarAlunos($alunos) {
      echo "<h2>Lista de Alunos:</h2>";
      foreach ($alunos as $aluno) {
         echo "<h3>Aluno: {$aluno['nome']}, Nota: {$aluno['nota']}.</h3>";
      }
   }

   function analisarAlunos($alunos) {
      $aprovados = 0;
      $reprovados = 0;
      foreach ($alunos as $aluno) {
         if ($aluno['nota'] >= 6.0) {
               $aprovados++;
         } else {
               $reprovados++;
         }
      }
      return ['aprovados' => $aprovados, 'reprovados' => $reprovados];
   }

   // Exemplo de uso das funções
   inserirAluno($alunos, 'Lucas', 5.0);
   removerAluno($alunos, 'Maria');
   alterarNota($alunos, 'Carlos', 4.5);
   consultarNota($alunos, 'Lucas');
   listarAlunos($alunos);
   $resultado = analisarAlunos($alunos);
   echo "<h2>Total de alunos aprovados: {$resultado['aprovados']}</h3>";
   echo "<h2>Total de alunos reprovados: {$resultado['reprovados']}</h3>";
?>