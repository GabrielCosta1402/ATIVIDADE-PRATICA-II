<?php 
$matriz1 = [];
$matriz2 = [];
$resultado = [];

echo "Digite os valores da primeira matriz 3x3:\n";
foreach (range(0, 2) as $i) {
    foreach (range(0, 2) as $j) {
        echo "Matriz1[$i][$j]: ";
        $matriz1[$i][$j] = (int) fgets(STDIN);
    }
}
echo "\nDigite os valores da segunda matriz 3x3:\n";
foreach (range(0, 2) as $i) {
    foreach (range(0, 2) as $j) {
        echo "Matriz2[$i][$j]: ";
        $matriz2[$i][$j] = (int) fgets(STDIN);
    }
}
foreach (range(0, 2) as $i) {
    foreach (range(0, 2) as $j) {
        $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
}
echo "\nMatriz resultante (soma das duas):\n";
foreach ($resultado as $linha) {
    foreach ($linha as $valor) {
        echo $valor . "\t";
    }
    echo "\n";
}
?>






