<?php
// 1. Iniciar sessão e conexão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>FarmaSync - Início</title>
    
    <style>
        /* Estilos para as animações e modais */
        .sobreposicao-tela {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        } 

        .cartao-informativo {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            animation: entradaSuave 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes entradaSuave {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .marcador-sucesso {
            width: 60px; height: 60px;
            background: #28a745;
            color: white;
            font-size: 30px;
            line-height: 60px;
            border-radius: 50%;
            margin: 0 auto 20px;
        }

        .acao-verde { background: #28a745; color: white; border: none; padding: 12px 40px; border-radius: 30px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .acao-verde:hover { background: #218838; transform: translateY(-2px); } 

        .marcador-boasvindas { font-size: 50px; margin-bottom: 15px; display: block; }
        .confirmar { background: #0A3871; color: white; border: none; padding: 12px 40px; border-radius: 30px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .confirmar:hover { background: #082d5a; transform: translateY(-2px); }

        /* Estilo para a notificação do carrinho */
        .aviso-moderno {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 10000;
            transition: all 0.5s ease;
        }
    </style>
</head>
<body>

    <!-- LOGICA: MODAIS DE STATUS -->
    <?php if(isset($_GET['status']) && $_GET['status'] == 'sucesso_exclusao'): ?>
        <div class="sobreposicao-tela">
            <div class="cartao-informativo">
                <div class="marcador-sucesso">✓</div>
                <h3>Conta Atualizada</h3>
                <p>Sua conta foi removida com sucesso. Esperamos ver você de volta em breve!</p>
                <button class="acao-verde" onclick="window.location.href='inicio.php'">Entendido</button>
            </div>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'sucesso_cadastro' && isset($_SESSION['nome_usuario'])): ?>
        <div class="sobreposicao-tela">
            <div class="cartao-informativo">
                <span class="marcador-boasvindas">👋</span>
                <h3>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?>!</h3>
                <p>Seu acesso à FarmaSync foi configurado corretamente!</p>
                <button class="confirmar" onclick="window.location.href='inicio.php'">Começar</button>
            </div>
        </div>
    <?php endif; ?>

    <!-- NOTIFICAÇÃO DO CARRINHO -->
    <?php if(isset($_SESSION['alerta_carrinho'])): ?>
        <div id="notificacao-temporaria" class="aviso-moderno">
            <div class="aviso-conteudo">
                <span>🛒 <?php echo $_SESSION['alerta_carrinho']; ?></span>
            </div>
        </div>
        <?php unset($_SESSION['alerta_carrinho']); ?>
        <script>
            setTimeout(() => {
                const el = document.getElementById('notificacao-temporaria');
                if(el) {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-20px)';
                    setTimeout(() => el.remove(), 500);
                }
            }, 3000);
        </script>
    <?php endif; ?>

    <header>
        <img src="img/logo.png" alt="Logo" class="logotipo">
        <nav>
            <ul class="menu">
                <li><a href="inicio.php">Início</a></li>
                <li><a href="produto.php">Produtos</a></li>
                <li><a href="quem-somos.html">Sobre</a></li>
            </ul>
        </nav>
        
        <div class="user-area" style="display: flex; align-items: center; gap: 15px;">
            <?php 
            $cor = "cornflowerblue";
            if (isset($_SESSION["nome_usuario"])) {
                echo "<div style='text-align:center;'>";
                echo   "<a href='perfil.php' style='text-decoration:none; color: $cor;'>";
                echo     "<img src='icons/user-solid-full.svg' alt='Login' class='icone'><br>";
                echo     "<span style='font-weight: bold;'>" . htmlspecialchars($_SESSION["nome_usuario"]) . "</span>";
                echo   "</a>";
                echo "</div>";
            } else { 
                echo "<div style='text-align:center;'>";
                echo   "<a href='login.html' style='color: $cor; text-decoration: none; font-weight: bold;'>";
                echo     "<img src='icons/user-solid-full.svg' alt='Login' class='icone'><br>Faça login";
                echo   "</a>";
                echo "</div>"; 
            }
            ?>
            <a href="carrinho.php"><img src="icons/cart-arrow-down-solid-full.svg" alt="Carrinho" class="icone"></a>
        </div>
    </header>

    <div class="container-body">
        <!-- CATEGORIAS -->
        <section>
            <div class="container-categorias">
                <div class="categoria">
                    <a href="#"><img src="icons/medicamento.png" alt="Medicamentos"></a>
                    <h3>Medicamentos</h3>
                </div>
                <div class="categoria">
                    <a href="#"><img src="icons/dermo.png" alt="Dermo"></a>
                    <h3>Dermo</h3>
                </div>
                <div class="categoria">
                    <a href="#"><img src="icons/infantil.png" alt="Infantil"></a>
                    <h3>Infantil</h3>
                </div>
                <div class="categoria">
                    <a href="#"><img src="icons/vitaminas.png" alt="Vitaminas"></a>
                    <h3>Vitaminas</h3>
                </div>
                <div class="categoria">
                    <a href="#"><img src="icons/promocoes.png" alt="Promoções"></a>
                    <h3>Promoções</h3>
                </div>
            </div>
        </section>

        <!-- BANNER -->
        <div class="container">
            <div class="banner-img">
                <img src="img/banner2.jpg" alt="Banner">
                <div class="main-text">
                    <h1>Na FarmaSync</h1>
                    <h2>Você encontra os melhores produtos farmacêuticos com qualidade e confiabilidade.</h2>
                </div>
            </div>
        </div>

        <!-- SEÇÃO DE PRODUTOS -->
        <section class="produtos">
            <h2 class="section-produtos-title">Produtos mais vendidos</h2>
            <hr>

            <?php
            // Array com os grupos de IDs para facilitar a manutenção
            $grupos_produtos = [
                [5, 6, 7, 8],
                [9, 10, 11, 12],
                [13, 14, 15, 16],
                [17, 18, 19, 20]
            ];

            foreach ($grupos_produtos as $ids) {
                $ids_string = implode(',', $ids);
                $pesquisa = "SELECT id_produto, nome, preco, imagem FROM produtos WHERE id_produto IN ($ids_string)";
                $resultado = mysqli_query($db, $pesquisa);

                echo '<div class="container-produtos">';
                while($linha = mysqli_fetch_assoc($resultado)) {
                    ?>
                    <div class="produto">
                        <a href="#"><img src="img/produtos/<?php echo $linha['imagem']; ?>" alt="Foto"></a>
                        <h3 class="produto-title"><?php echo htmlspecialchars($linha['nome']); ?></h3>
                        <p><strong>R$ <?php echo number_format($linha['preco'], 2, ',', '.'); ?></strong></p>
                        <a href="adicionar.php?id_produto=<?php echo $linha['id_produto']; ?>">
                            <button class="btn">Adicionar ao carrinho</button>
                        </a>
                    </div>
                    <?php
                }
                echo '</div>';
            }
            ?>
        </section>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-contacts">
                <img src="img/logo.png" alt="Logo" class="logotipo">
                <div class="footer-socialmidia">
                    <a href="#" class="footer-link" id="instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="footer-link" id="github"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="footer-link" id="whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <ul class="footer-list">
                <li><h3>Institucional</h3></li>
                <li><a href="#" class="footer-link">Sobre nós</a></li>
                <li><a href="#" class="footer-link">Bulas de A à Z</a></li>
                <li><a href="#" class="footer-link">Todas as Marcas</a></li>
            </ul>

            <ul class="footer-list">
                <li><h3>Atendimento</h3></li>
                <li><a href="#" class="footer-link">Email</a></li>
                <li><a href="#" class="footer-link">FAQ</a></li>
            </ul>

            <div class="footer-feedback">
                <h3>Feedback</h3>
                <p>Deixe sua avaliação e sugestões de melhorias.</p>
                <div class="input-group">
                    <input type="email" placeholder="Seu email">
                    <button><i class="fa-regular fa-envelope"></i></button>
                </div>
            </div>
        </div>

        <div class="footer-copyright">
            &#169 FarmaSync 2026<br>
            Consulte sempre um médico antes de usar qualquer medicamento.
        </div>
    </footer>
</body>
</html>