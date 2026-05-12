<?php
session_start();
header('Content-Type: application/json');

ini_set('display_errors', 0);

$response = ['success' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_produto'], $_POST['quantidade'])) {
    $id = (int)$_POST['id_produto'];
    $mudanca = (int)$_POST['quantidade'];

    
    if (isset($_SESSION['carrinho'][$id])) {
        
        $nova_qtd = $_SESSION['carrinho'][$id]['quantidade'] + $mudanca;

        if ($nova_qtd < 1) {
            $nova_qtd = 1;
        }

        $_SESSION['carrinho'][$id]['quantidade'] = $nova_qtd;

        $preco = $_SESSION['carrinho'][$id]['preco'];
        $subtotal_item = $nova_qtd * $preco;

        $total_geral = 0;
        foreach ($_SESSION['carrinho'] as $item) {
            $total_geral += ($item['preco'] * $item['quantidade']);
        }

        $response = [
            'success' => true,
            'nova_quantidade' => $nova_qtd,
            'valor_da_linha' => number_format($subtotal_item, 2, ',', '.'),
            'novo_subtotal' => number_format($total_geral, 2, ',', '.')
        ];
    } else {
        $response['erro'] = "Produto não encontrado no carrinho.";
    }
}

echo json_encode($response);
exit;