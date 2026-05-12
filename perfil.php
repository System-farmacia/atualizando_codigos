<?php
session_start();
  
if (!isset($_SESSION["usuario_id"])) {
    header("Location: inicio.php"); 
    exit();
}

include "db.php"; 
    
$dadosconsulta = $db->prepare("SELECT * FROM usuarios WHERE usuario_id = ?");
$dadosconsulta->bind_param("i", $_SESSION["usuario_id"]); 
$dadosconsulta->execute(); 
$resultado = $dadosconsulta->get_result(); 
$user_data = $resultado->fetch_assoc();

if (!$user_data) {
    header("Location: home.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/perfil-style.css">
    <title>Página de Perfil</title>
    <style>
        /* Estilos do Modal de Confirmação */
        .modal-container {
            display: none; 
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        .modal-conteudo {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            max-width: 400px;
            width: 85%;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-conteudo h3 {
            margin-top: 0;
            color: #d9534f;
            font-size: 1.5rem;
        }

        .modal-conteudo p {
            color: #555;
            margin: 15px 0 25px;
            line-height: 1.5;
        }

        .modal-botoes {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-modal {
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            border: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-cancelar {
            background-color: #f0f0f0;
            color: #333;
        }

        .btn-cancelar:hover {
            background-color: #e2e2e2;
        }

        .btn-confirmar {
            background-color: #ff4d4d;
            color: white;
        }

        .btn-confirmar:hover {
            background-color: #cc0000;
            box-shadow: 0 4px 10px rgba(255, 77, 77, 0.3);
        }
    </style>
</head>
<body>

    <header>
        <img src="img/logo.png" alt="Logo" class="logotipo">
    </header>

    <main>
        <?php if(isset($_SESSION['mensagem_sucesso'])): ?>
            <div class="alerta-sucesso">
                <img src="icons/check-circle.svg" width="20">
                <span><?php echo $_SESSION['mensagem_sucesso']; ?></span>
                <?php unset($_SESSION['mensagem_sucesso']); ?>
            </div>
        <?php endif; ?>

        <a href="inicio.php" class="link-perfil">
            <h1 class="title"> < Perfil </h1>
        </a>

        <div class="container">
            <section class="first-section">
                <div class="moldura">
                    <div class="circulo">
                        <img src="icons/user-solid-full.svg" alt="foto-perfil">
                    </div>
                </div>

                <h2>Informações pessoais</h2>

                <div class="dados-pessoais">
                    <div class="camp">
                        <p class="label">Gênero</p>
                        <div class="genero-opcoes">
                            <input type="radio" id="masculino" name="genero" value="Masculino" <?php if ($user_data['genero'] === 'Masculino') echo 'checked'; ?>>
                            <label class="input-genero" for="masculino">Masculino</label>

                            <input type="radio" id="feminino" name="genero" value="Feminino" <?php if ($user_data['genero'] === 'Feminino') echo 'checked'; ?>>
                            <label class="input-genero" for="feminino">Feminino</label>

                            <input type="radio" id="prefiro-nao-dizer" name="genero" value="Prefiro não dizer" <?php if ($user_data['genero'] === 'Prefiro não dizer') echo 'checked'; ?>>
                            <label class="input-genero" for="prefiro-nao-dizer">P. não dizer</label>

                            <input type="radio" id="outro" name="genero" value="Outro" <?php if ($user_data['genero'] === 'Outro') echo 'checked'; ?>>
                            <label class="input-genero" for="outro">Outro</label>
                        </div>
                    </div>

                    <div class="camp">
                        <p class="label">Nome</p>
                        <div class="valor"><?php echo $user_data['nome_usuario'] ?: "Não disponível"; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">Email</p>
                        <div class="valor"><?php echo $user_data['email_usuario']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">CPF</p>
                        <div class="valor"><?php echo $user_data['CPF']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">Nascimento</p>
                        <div class="valor"><?php echo $user_data['data_de_nasc']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">Rua</p>
                        <div class="valor"><?php echo $user_data['logradouro']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">Bairro</p>
                        <div class="valor"><?php echo $user_data['bairro']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">Cidade</p>
                        <div class="valor"><?php echo $user_data['Cidade']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">Estado</p>
                        <div class="valor"><?php echo $user_data['estado']; ?></div>
                    </div>

                    <div class="camp">
                        <p class="label">CEP</p>
                        <div class="valor"><?php echo $user_data['cep']; ?></div>
                    </div>

                    <div class="acoes">
                        <a class="link-sair" href="logout.php">Sair</a><br>
                        <a class="alterar-dados" href="update.php">Atualizar Dados</a><br>
                        <!-- Removido o onclick para usar o Modal personalizado -->
                        <a class="deletar-dados" href="#" id="abrir-modal">Excluir Conta</a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Estrutura do Modal Personalizado -->
    <div id="modal-confirmacao" class="modal-container">
        <div class="modal-conteudo">
            <h3>Excluir Conta</h3>
            <p>Você realmente deseja excluir sua conta? Esta ação é permanente e todos os seus dados serão removidos.</p>
            <div class="modal-botoes">
                <button type="button" class="btn-modal btn-cancelar" id="btn-cancelar">Cancelar</button>
                <a href="delete.php" class="btn-modal btn-confirmar">Sim, Excluir</a>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modal-confirmacao');
        const btnAbrir = document.getElementById('abrir-modal');
        const btnCancelar = document.getElementById('btn-cancelar');

        // Mostra o modal
        btnAbrir.addEventListener('click', function(e) {
            e.preventDefault();
            modal.style.display = 'flex';
        });

        // Fecha o modal ao cancelar
        btnCancelar.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        // Fecha o modal se clicar fora da caixa branca
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>

</body>
</html>