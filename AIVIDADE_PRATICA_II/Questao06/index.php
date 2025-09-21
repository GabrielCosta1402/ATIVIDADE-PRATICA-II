<?php
function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * ($raio * $raio);
}

echo "Qual figura deseja calcular? (quadrado, retangulo, circulo): ";
$figura = trim(fgets(STDIN));

if ($figura == "quadrado") {
    echo "Digite o lado: ";
    $lado = (float) fgets(STDIN);
    $area = areaQuadrado($lado);
    echo "A área do quadrado é: $area\n";

} elseif ($figura == "retangulo") {
    echo "Digite a base: ";
    $base = (float) fgets(STDIN);
    echo "Digite a altura: ";
    $altura = (float) fgets(STDIN);
    $area = areaRetangulo($base, $altura);
    echo "A área do retângulo é: $area\n";

} elseif ($figura == "circulo") {
    echo "Digite o raio: ";
    $raio = (float) fgets(STDIN);
    $area = areaCirculo($raio);
    echo "A área do círculo é: $area\n";

} else {
    echo "Figura inválida! Digite quadrado, retangulo ou circulo.\n";
}
?>
