<?php  

$vendinha = [

["nome" =>  "abroba", "quantidade" => 1, "preco" => 99],
["nome" =>  "pecanha", "quantidade" => 3, "preco" => 199 ],
["nome" =>  "rucula", "quantidade" => 4, "preco" => 9  ]

];

foreach ($vendinha as $itens) {

 $valor = $itens["quantidade"] * $itens["preco"];
echo $itens["nome"] . "|" . $itens["quantidade"] . "|" . $itens["preco"] . "|" . $valor . "\n";
}

?>


