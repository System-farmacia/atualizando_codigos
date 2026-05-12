<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php"; // require_once é mais seguro para arquivos vitais como banco de dados

// 1. Captura e sanitização do ID
$id = isset($_GET['id_produto']) ? (int)$_GET['id_produto'] : 0;

if ($id <= 0) {
    header("Location: inicio.php");
    exit;
}

// 2. Busca o produto usando Prepared Statement
$query = "SELECT id_produto, nome, preco, imagem, descricao FROM produtos WHERE id_produto = ? LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$produto = $resultado->fetch_assoc();

// 3. Processamento do Carrinho
if ($produto) {
    $id_p = $produto['id_produto'];

    // Inicializa o carrinho se não existir
    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }

    // Se o produto já está no carrinho, apenas incrementa a quantidade
    if (isset($_SESSION['carrinho'][$id_p])) {
        $_SESSION['carrinho'][$id_p]['quantidade']++;
    } else {
        // Se é novo, adiciona o array completo
        $_SESSION['carrinho'][$id_p] = [
            'id_produto' => $id_p,
            'nome'       => $produto['nome'],
            'imagem'     => $produto['imagem'],
            'preco'      => $produto['preco'],
            'descricao'  => $produto['descricao'],
            'quantidade' => 1
        ];
    }

    // 4. Feedback e Redirecionamento
    $_SESSION['alerta_carrinho'] = "Produto adicionado ao carrinho!";

    $stmt->close(); // Fecha o statement para liberar memória
    header("Location: inicio.php");
    exit;

} else {
    // Caso o ID seja válido mas o produto não exista no banco
    $_SESSION['alerta_erro'] = "Produto não encontrado."; 
    header("Location: inicio.php");
    exit;
}