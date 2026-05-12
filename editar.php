<?php
session_start();
include 'db.php';
$_SESSION["usuario_id"];

   ?>




  <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de cadastro - Usuario</title>
    
</head>
<body>

  
  

    



    <div class="form-container">
        <h3>Atualizar cadastro</h3>
        <form action="" method="POST"

             <input type="hidden" name="usuario_id" value="<?php echo $_SESSION['usuario_id']; ?>">

            <label>Nome:</label>
            <input type="text" id="edit-nome" name="nome_usuario" required>

            <label> Email: </label>
            <input type="text" id="edit-preco" name="email_usuario" required>

            <label>Rua:</label>
            <input type="text" id="edit-quantidade" name="logradouro" required>
           
            <label>Bairro:</label>
            <input type="text" id="edit-quantidade" name="bairro" required>
            
            <label>Cidade:</label>
            <input type="text" id="edit-quantidade" name="Cidade" required>
            
            <label>Estado:</label>
            <input type="text" id="edit-quantidade" name="estado" required>
             
            <label>Cep:</label>
            <input type="text" id="edit-quantidade" name="cep" required>
            
            <label>Senha:</label>
            <input type="text" id="edit-quantidade" name="senha_usuario" required>
            
            

             <?php
            echo "<button type='submit' style='width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; cursor: pointer; margin-top: 200px;' onclick='atualizarDados(document.getElementById(\"edit-id\").value);' value='Salvar'>
                Salvar Alterações
            </button>";
            ?>
        </form>
    </div>

  
<?php
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario_id'])){
$id = $_POST['usuario_id'];
$nome = $_POST['nome_usuario'];
$Email = $_POST['email_usuario'];
$Logradouro = $_POST['logradouro'];
$Bairro= $_POST['bairro'];
$Cidade= $_POST['Cidade'];
$Estado= $_POST['estado'];
$Cep= $_POST['cep'];
$Senha= $_POST['senha_usuario'];



$dados = "UPDATE Usuarios SET nome_usuario = $nome, email_usuario = $Email, logradouro = $Logradouro, bairro = $Bairro , Cidade = $Cidade, estado = $Estado, cep = $Cep , senha_usuario = $Senha WHERE usuario_id = $id";
 $db->query($dados);


}



?>


</body>
</html>