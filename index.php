<?php
$nomeProduto = ("Cadeira Gamer");
$precoUnitario = ("350.00");
$quantidade = ("5");
$desconto = ("0.10");

$subtotal = ($precoUnitario * $quantidade);
$valorDesconto = ($subtotal * $desconto);
$valorFinal = ($subtotal - $valorDesconto);

echo "Produto: $nomeProduto" | "Quantidade: $quantidade" | "Valor Final: $valorFinal";
if ($quantidade = 0) {
    echo "<br>Status: Produto Esgotado!";
} else if ($quantidade > 0 && $quantidade <= 5){
    echo "<br>Status: Estoque crítico! Adicionar fornecedor.";
} else { 
    echo "<br>Status: Estoque Normal.";
}
if ($valorFinal > 1000){
    echo "<br>Aviso: Venda de alto valor. Aplicar brinde especial na embalagem";
}

Array ($categorias = ["Eletrônicos", "Móveis", "Informática", "Games", "Livros"]);

//var_dump($categorias);

foreach ($categorias as $item) {
    echo "Categorias disponível:" . $item . "<br>";
}