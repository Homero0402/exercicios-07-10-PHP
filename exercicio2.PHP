<?php
$numeros = [5, -3, 0, 12, -8, 7, -1, 6, 9, -4];

$positivos = 0;
$negativos = 0;
$pares = 0;
$impares = 0;

foreach ($numeros as $num) {
    if ($num > 0) {
        $positivos++;
    } elseif ($num < 0) {
        $negativos++;
    }

    if ($num % 2 == 0) {
        $pares++;
    } else {
        $impares++;
    }
}

echo "Números positivos: $positivos\n";
echo "Números negativos: $negativos\n";
echo "Números pares: $pares\n";
echo "Números ímpares: $impares\n";
?>
