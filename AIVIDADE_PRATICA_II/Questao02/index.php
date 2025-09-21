<?php 

$numeros = [];

foreach (range(1, 10) as $i) {
    echo "Digite o número $i: ";
    $num = (int) fgets(STDIN);
    $numeros[] = $num;
}

$pares = [];
$impares = [];

foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        $pares[] = $n;
    } else {
        $impares[] = $n;
    }
}

echo "\nNúmeros pares:\n";
foreach ($pares as $p) {
    echo "$p\n";
}

echo "\nNúmeros ímpares:\n";
foreach ($impares as $im) {
    echo "$im\n";
}
?>
