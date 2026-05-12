<?php
session_start(); // Inicia a sessão para armazenar informações do usuário
include 'db.php'; // Inclui o arquivo de conexão com o banco de dados

// Adicionamos as informações dos usuários no banco de dados, usando o método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome_usuario'] ?? '';
    $cpf = $_POST['CPF'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $logradouro = $_POST['logradouro'] ?? '';
    $bairro = $_POST['bairro'] ?? '';
    $cidade = $_POST['Cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $cep = $_POST['cep'] ?? '';
    $email = $_POST['email_usuario'] ?? '';
    $senha = $_POST['senha_usuario'] ?? '';
    $data_nascimento = $_POST['data_de_nasc'] ?? '';

    // Verifica se os campos obrigatórios não estão vazios
    if ($nome != '' && $email != '' && $senha != '' && $cpf != '' && $genero != '' && $logradouro != '' && $bairro != '' && $cidade != '' && $estado != '' && $cep != '' && $data_nascimento != '') {

        // Prepara a consulta SQL para inserir os dados
        // Nota: Recomenda-se usar Prepared Statements no futuro para maior segurança contra SQL Injection
        $sql = "INSERT INTO usuarios (nome_usuario, CPF, genero, logradouro, bairro, Cidade, estado, cep, email_usuario, senha_usuario, data_de_nasc) 
                VALUES ('$nome', '$cpf', '$genero', '$logradouro', '$bairro', '$cidade', '$estado', '$cep', '$email', '$senha', '$data_nascimento')";

        if ($db->query($sql) === TRUE) {
            // Armazena o ID e o Nome na sessão para uso imediato
            $_SESSION["usuario_id"] = $db->insert_id; 
            $_SESSION["nome_usuario"] = $nome;

            // Redireciona para a página inicial com o parâmetro de status para ativar o Modal de Boas-Vindas
            header("Location: inicio.php?status=sucesso_cadastro");
            exit(); 
        } else {
            // Caso ocorra erro no banco, redireciona informando o erro (opcional)
            header("Location: cadastro.html?status=erro_banco");
            exit();
        }
    } else {
        // Redireciona se houver campos vazios
        header("Location: cadastro.html?status=campos_vazios");
        exit();
    }
}

$db->close(); // Fecha a conexão com o banco de dados
?>