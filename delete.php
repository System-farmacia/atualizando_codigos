<?php 
session_start();
include "db.php"; 

// 1. Verifica se o usuário está logado
if(!isset($_SESSION["usuario_id"])) {
    header("Location: inicio.php");
    exit();
}

$usuario_id = $_SESSION["usuario_id"];

// 2. Primeiro, deleta os pedidos (Filhos) para evitar erro de Chave Estrangeira
$deleta_pedidos = $db->prepare("DELETE FROM pedidos WHERE usuario_id = ?");
$deleta_pedidos->bind_param("i", $usuario_id);
$deleta_pedidos->execute();
$deleta_pedidos->close();

// 3. Agora deleta o usuário (Pai)
$dados = $db->prepare("DELETE FROM usuarios WHERE usuario_id = ?");
$dados->bind_param("i", $usuario_id);

if($dados->execute()){
    // Sucesso: Limpa a sessão e redireciona com parâmetro de sucesso
    session_unset();
    session_destroy(); 
    $dados->close();
    $db->close();
    header("Location: inicio.php?status=sucesso_exclusao");
    exit();
} else {
    // Erro: Redireciona de volta para o perfil com parâmetro de erro
    $dados->close();
    $db->close();
    header("Location: perfil.php?status=erro_exclusao");
    exit();
}
?>