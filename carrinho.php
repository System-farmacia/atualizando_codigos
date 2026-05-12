<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/stylecarrinho.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Meu Carrinho | Loja Online</title>


<style>
/* estilizacao da modal de confirmacao */
.sobreposicao-confirmacao {
position: fixed;
top: 0; left: 0;
width: 100%; height: 100%;
background: rgba(0, 0, 0, 0.6);
display: none; 
justify-content: center;
align-items: center;
z-index: 10000;
backdrop-filter: blur(4px);
}

.caixa-alerta {
background: #fff;
padding: 30px;
border-radius: 15px;
text-align: center;
max-width: 350px;
width: 90%;
box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.botoes-alerta {
display: flex;
gap: 10px;
justify-content: center;
margin-top: 20px;
}

.btn-confirmar {
background-color: #d9534f; 
color: white; 
border: none; 
padding: 10px 25px;
border-radius: 8px; 
cursor: pointer; 
font-weight: bold;
}

.btn-cancelar {
background-color: #e0e0e0; color: #333; border: none; padding: 10px 25px;
border-radius: 8px; cursor: pointer; font-weight: bold;
}

/* efeitozinho no hover */
.btn-confirmar:hover { background-color: #c9302c; }
.btn-cancelar:hover { background-color: #d1d1d1; }
</style>


</head>
<body>

<!-- div que faz o popup de esvaziar -->
<div id="modal-esvaziar" class="sobreposicao-confirmacao">
    <div class="caixa-alerta">
        <h3 style="margin-bottom:15px; color:#333;">Esvaziar carrinho?</h3>
        <p>Todos os itens selecionados serão removidos permanentemente.</p>
        <div class="botoes-alerta">
            <button class="btn-cancelar" onclick="fecharConfirmacao()">Cancelar</button>
            <button class="btn-confirmar" onclick="confirmarEsvaziar()">Sim, esvaziar</button>
        </div>
    </div>
</div>

<?php if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])): ?>
    <!-- carrinho vazio -->
    <div class="carrinho-vazio-container">
        <div class="carrinho-vazio-conteudo">
            <div class="icone-wrapper">
                <img class="carrinho-vazio-img" src="img/carrinho.png" alt="Carrinho Vazio">
            </div>
            <h2 class="titulo-carrinho-vazio">Seu carrinho está vazio</h2>
            <p class="subtitulo-carrinho-vazio">Parece que você ainda não adicionou nenhum produto ao seu carrinho.</p>
            <a href="inicio.php" class="btn-voltar-link">
                <button class="btn btn--primario btn--largo">Voltar ao catálogo</button>
            </a>
        </div>
    </div>

<?php else: ?>
    <main class="main-carrinho">
        <section class="conteiner">
            <header class="carrinho-header">
                <h1 class="titulo-principal">Meu carrinho</h1>
                <span class="contador-itens"><?php echo count($_SESSION['carrinho']); ?> itens selecionados</span>
            </header>
            
            <div class="carrinho-lista"> 
                <div class="legenda">
                    <span>Produto</span>
                    <span>Subtotal</span>
                    <span>Quantidade</span>
                </div>

                <?php
                $total_final = 0; // mudei o nome pra ficar mais simples
                foreach ($_SESSION['carrinho'] as $item): 
                    $sub = $item['preco'] * $item['quantidade'];
                    $total_final += $sub;
                ?>
    <article class="produto" id="produto-row-<?php echo $item['id_produto']; ?>">
        <div class="info-produto">
            <div class="img-wrapper">
                <img class="img-produto" src="img/produtos/<?php echo $item['imagem']; ?>" alt="foto">
            </div>
            <div class="desc">
                <h2 class="titulo-produto"><?php echo htmlspecialchars($item['nome']); ?></h2>
                <p class="produto-descricao"><?php echo htmlspecialchars($item['descricao']); ?></p>
            </div>
        </div>

        <div class="preco-wrapper">
            <span class="produto-preco" id="subtotal-item-<?php echo $item['id_produto']; ?>">
                R$ <?php echo number_format($sub, 2, ',', '.'); ?>
            </span>
        </div>

        <div class="produto-acoes">
            <div class="produto-quantidade">
                <button class="quantidade-btn" onclick="alterarQuantidade(<?php echo $item['id_produto']; ?>, -1)">-</button>
                <span class="quantidade-valor" id="qtd_<?php echo $item['id_produto']; ?>"><?php echo $item['quantidade']; ?></span>
                <button class="quantidade-btn" onclick="alterarQuantidade(<?php echo $item['id_produto']; ?>, 1)">+</button>
            </div>

            <a href="remover.php?id=<?php echo $item['id_produto']; ?>" class="btn-excluir-link">
                <button class="btn-excluir">Remover</button>
            </a>
        </div>
    </article>
                <?php endforeach; ?>

                <footer class="carrinho-resumo">
                    <div class="resumo-total">
                        <span class="total-label">Total do pedido:</span>
                        <strong id="total-geral">R$ <?php echo number_format($total_final, 2, ',', '.'); ?></strong>
                    </div>
                    <div class="botoes-grupo">
                        <a href="inicio.php"><button class="btn btn--secundario">Continuar Comprando</button></a>
                        
                        <!-- botao de limpar -->
                        <button class="btn btn--outline" onclick="abrirConfirmacao()">Limpar Tudo</button>
                        
                        <a href="formularioDeCompra.php"><button class="btn btn--primario btn--finalizar">Finalizar Compra</button></a>
                    </div>
                </footer>
            </div>
        </section>
    </main>
<?php endif; ?>

<script>
// funcoes da modal
function abrirConfirmacao() {
    document.getElementById('modal-esvaziar').style.display = 'flex';
}

function fecharConfirmacao() {
    document.getElementById('modal-esvaziar').style.display = 'none';
}

function confirmarEsvaziar() {
    window.location.href = 'limparsessaocarrinho.php';
}

// ajax pra mudar a qtde sem dar refresh na pagina
async function alterarQuantidade(id, valor) {
    const dados = new FormData();
    dados.append('id_produto', id);
    dados.append('quantidade', valor);

    try {
        const req = await fetch('atualizar_carrinho.php', {
            method: 'POST',
            body: dados
        });

        const res = await req.json();

        if (res.success) {
            document.getElementById(`qtd_${id}`).innerText = res.nova_quantidade;
            document.getElementById(`subtotal-item-${id}`).innerText = `R$ ${res.valor_da_linha}`;
            document.getElementById('total-geral').innerText = `R$ ${res.novo_subtotal}`;
        }
    } catch (e) {
        console.log('erro ao atualizar qtde: ', e);
    }
}
</script>
</body>
</html>