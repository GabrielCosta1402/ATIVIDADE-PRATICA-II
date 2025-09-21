<?php 

$frutas = [];
foreach (range(1, 5) as $i) {
    echo "Digite a fruta $i: ";
    $fruta = trim(fgets(STDIN));
    $frutas[] = $fruta;
}

sort($frutas);
echo "\nVocê digitou:\n";
foreach ($frutas as $f) 
    echo "\n$f";

?>















