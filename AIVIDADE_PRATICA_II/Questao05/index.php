<?php
function celsiusParaFahrenheit($c) {
    return ($c * 9/5) + 32;
}
function fahrenheitParaCelsius($f) {
    return ($f - 32) * 5/9;
}
echo "Digite a temperatura: ";
$temperatura = (float) fgets(STDIN);
echo "Digite a escala (C para Celsius, F para Fahrenheit): ";
$escala = trim(fgets(STDIN));

if ($escala == "C") {
    $resultado = celsiusParaFahrenheit($temperatura);
    echo "$temperatura °C equivale a $resultado °F\n";
} elseif ($escala == "F") {
    $resultado = fahrenheitParaCelsius($temperatura);
    echo "$temperatura °F equivale a $resultado °C\n";
} else {
    echo "Escala inválida! Digite apenas C ou F.\n";
}
?>
