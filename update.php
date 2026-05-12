<?php
session_start();
include "db.php";
$_SESSION["usuario_id"];
if(!isset($_SESSION["usuario_id"])){
    echo "<script>alert('Acesso negado. Por favor, faça login para acessar esta página.');</script>";
    echo "<script>window.location.href = 'login.html';</script>";
    exit();
}

$dados_usuario = "SELECT * FROM usuarios WHERE usuario_id = ?"; // Prepara a consulta SQL para selecionar os dados do usuário com base no ID armazenado na sessão
$stmt = $db->prepare($dados_usuario);
$stmt->bind_param("i",$_SESSION["usuario_id"]);
$stmt->execute();
$resultado = $stmt->get_result();
$user_data = $resultado->fetch_assoc();



?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/update.css">
    <title>Atualização de Conta</title>
</head>
<body>

    <header>
        <img src="img/logo.png" alt="Logo" class="logotipo">
    </header>

    <main>
        <a href="inicio.php" class="link-perfil">
        <h1 class="title"> < Perfil </h1></a>

        <div class="container">

            <section class="first-section">
                <div class="moldura">
                    <div class="circulo">
                        <img src="icons/user-solid-full.svg" alt="foto-perfil">
                    </div>
                </div>

                <h2>Atualize seus dados</h2>

                <div class="dados-pessoais">
                
         <form action="" method="POST">
                    <div class="camp">
                        <p class="label">Nome</p>
                        <label for="nome"    class="label"><input type="text" id="nome" name="nome_usuario" value="<?php echo $user_data['nome_usuario']; ?>"></label>
                    </div>

                       

                    <div class="camp">
                        <p class="label">Email</p>
                        <label for="email" class="label"><input type="text" id="email" name="email_usuario" value="<?php echo $user_data['email_usuario']; ?>"></label>
                    </div>

                    <div class="camp">
                        <p class="label">CPF</p>
                        <label for="cpf" class="label"><input type="text" id="cpf" name="CPF" value="<?php echo $user_data['CPF']; ?>"></label>
                    </div>

                    <div class="camp">
                        <p class="label">Nascimento</p>
                        <label for="nascimento" class="label"><input type="text" id="data_de_nasc" name="nascimento" value="<?php echo $user_data['data_de_nasc']; ?>"></label>
                    </div>

                   
                        <div class="camp">
                            <p class="label">Rua</p>
                            <label for="rua" class="label"><input type="text" id="rua" name="logradouro" value="<?php echo $user_data['logradouro']; ?>"></label>
                        </div>

                        

                         <div class="camp">
                            <p class="label">Bairro</p>
                            <label for="bairro" class="label"><input type="text" id="bairro" name="bairro" value="<?php echo $user_data['bairro']; ?>"></label>

                        </div>

                          <div class="camp">
                            <p class="label">Cidade</p>
                            <label for="cidade" class="label"><input type="text" id="cidade" name="Cidade" value="<?php echo $user_data['Cidade']; ?>"></label>
                        </div>

                            <div class="camp">
                                <p class="label">Estado</p>
                                <label for="estado" class="label"><input type="text" id="estado" name="estado" value="<?php echo $user_data['estado']; ?>"></label>



                        <div class="camp">
                            <p class="label">CEP</p>
                            <label for="cep" class="label"><input type="text" id="cep" name="cep" value="<?php echo $user_data['cep']; ?>"></label>
                        </div>
                    </div>
                     <a class="link-sair" href="perfil.php">Voltar</a>
                     <button type="submit" class="alterar-dados">Salvar</button>
                    </div>
         </form>
            </section>
            

        </div>
    </main>


<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
$id = $_SESSION['usuario_id'];//AQUI TEM QUE SER EM CIMA DA SESSÃO DO USUARIO QUE TÁ COM SEU ID LOGADO, PARA QUE ELE ATUALIZE OS DADOS DO USUÁRIO CORRETO, SE NÃO VAI DAR ERRO DE UPDATE, PERCEBA QUE SE EU COLOCAR $_POST VAI DAR ERRO PORQUE NO FORMULARIO EU NÃO TENHO UM INPUT COM O NOME "ID", ENTÃO EU TENHO QUE PEGAR O ID DO USUÁRIO LOGADO NA SESSÃO, PORQUE A SESSÃO ARMAZENA O ID DO USUÁRIO QUANDO ELE FAZ LOGIN, ENTÃO EU POSSO USAR ESSE ID PARA SABER QUAL USUÁRIO EU PRECISO ATUALIZAR NO BANCO DE DADOS.
$nome = $_POST['nome_usuario'];
$Email = $_POST['email_usuario'];
$Logradouro = $_POST['logradouro'];
$Bairro = $_POST['bairro'];
$Cidade= $_POST['Cidade'];
$Estado= $_POST['estado'];
$Cep= $_POST['cep'];





$dados = "UPDATE Usuarios SET nome_usuario = ?, email_usuario = ?, logradouro = ?, bairro = ?, Cidade = ?, estado = ?, cep = ? WHERE usuario_id = ?";
$stmt = $db->prepare($dados);
$stmt->bind_param("sssssssi", $nome, $Email, $Logradouro, $Bairro, $Cidade, $Estado, $Cep, $id);//ssssssi - string, string, string, string, string, string, integer (tipos dos parâmetros)
if($stmt->execute()) {
    // Atualiza o nome na sessão para refletir no cabeçalho
    $_SESSION['nome_usuario'] = $nome; 
    
    // Cria uma mensagem de sucesso na sessão
    $_SESSION['mensagem_sucesso'] = "Dados atualizados com sucesso!";
    
    // Redireciona para a página de perfil
    header("Location: perfil.php");
    exit(); 
} else {
    $erro = "Erro ao atualizar os dados.";
}
}
$dados_usuario = "SELECT * FROM usuarios WHERE usuario_id = ?"; // Prepara a consulta SQL para selecionar os dados do usuário com base no ID armazenado na sessão
$stmt = $db->prepare($dados_usuario);
$stmt->bind_param("i",$_SESSION["usuario_id"]);
$stmt->execute();
$resultado = $stmt->get_result();
$user_data = $resultado->fetch_assoc();


?>


</body>
</html>