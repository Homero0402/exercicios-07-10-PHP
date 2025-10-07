<?php
$valores = [2, 4, 6, 8, 10, 12, 14, 16, 18, 20];

$numeroMultiplicador = 3;

echo "Número informado pelo usuário: $numeroMultiplicador\n";
echo "Resultado da multiplicação:\n";

foreach ($valores as $valor) {
    $resultado = $valor * $numeroMultiplicador;
    echo "$valor x $numeroMultiplicador = $resultado\n";
}
?>
