<?php

$alunos = [
    ["nome" => "Ana", "nota" => 7.5],
    ["nome" => "Bruno", "nota" => 8.0],
    ["nome" => "Carla", "nota" => 9.2],
    ["nome" => "Daniel", "nota" => 6.3],
    ["nome" => "Elisa", "nota" => 5.7],
    ["nome" => "Felipe", "nota" => 8.9],
    ["nome" => "Gabriela", "nota" => 7.1],
    ["nome" => "Henrique", "nota" => 6.8],
    ["nome" => "Isabela", "nota" => 9.5],
    ["nome" => "João", "nota" => 7.9]
];

$soma = 0;
$maiorNota = 0;
$melhorAluno = "";

foreach ($alunos as $aluno) {
    $soma += $aluno["nota"];

    if ($aluno["nota"] > $maiorNota) {
        $maiorNota = $aluno["nota"];
        $melhorAluno = $aluno["nome"];
    }
}

$media = $soma / count($alunos);

echo "Média da turma: " . number_format($media, 2) . "\n";
echo "Aluno com a maior nota: $melhorAluno ({$maiorNota})\n";
?>
