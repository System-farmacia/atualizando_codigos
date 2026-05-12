<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/produto.css">
    <title>Produtos</title>
</head>
<body>

    <header>
        
        <img src="img/logo.png" alt="Logo" class="logotipo">
        <nav>
            <ul class="menu">
                <li><a href="inicio.php">Início</a></li>
                <li><a href="produto.php">Produtos</a></li>
                <li><a href="quem-somos.html">Sobre</a></li>
            </ul>
        </nav>

        <?php 

$cor="cornflowerblue";
$margin="60px 0px 0 -25px";
if (isset($_SESSION["nome_usuario"])) {
     echo "<div style='margin: " . $margin . "; text-align:center;'>";
     echo  "<a href= 'perfil.php' style='text-decoration:none; color: " . $cor . ";'>";
     echo "<img src='icons/user-solid-full.svg' alt='Login' class='icone';'>";
     echo  "<br>";
        echo "<p style='color: " . $cor . ";'font-weight: bold;'>" . $_SESSION["nome_usuario"] . "</p>";
        echo "</a>";
     echo "</div>";
      
     } else { echo "<div style='margin: 60px 0px 0 -45px; text-align:center;'>";
    echo "<a href='login.html' style='color: $cor; text-decoration: none; font-weight: bold;'>";
    echo "<img style=' margin-bottom: 30px; margin-left:20px;' src='icons/user-solid-full.svg' alt='Login' class='icone'><br>Faça login";
    echo "</a>";
    echo "</div>"; }

?>
        <a href="carrinho.php"><img src="img/cart-arrow-down-solid-full.svg" alt="Carrinho" class="icone"></a>
    </header>

    <div class="container">
        <h1 class="titulo-principal">Confira nossos produtos</h1>

        <div class="container-produto">
<!-- FILTRO DE PRODUTOS -->
            <div class="filtro">
                <fieldset class="filtro-categoria">
                    <legend class="titulo-categoria">FILTRAR</legend>
                    <div class="filtro-item">
                        <input type="checkbox" id="filtro-todos" name="categoria" value="todos">
                        <label for="filtro-todos">Mostrar todos</label>
                    </div>
                    <div class="filtro-item">
                        <input type="checkbox" id="filtro-medicamentos" name="categoria" value="Medicamentos">
                        <label for="filtro-medicamentos">Medicamentos</label>
                    </div>
                    <div class="filtro-item">
                        <input type="checkbox" id="filtro-dermatologicos" name="categoria" value="Vitaminas">
                        <label for="filtro-dermatologicos">Vitaminas</label>
                    </div>
                    <div class="filtro-item">
                        <input type="checkbox" id="filtro-outros" name="categoria" value="Infatil">
                        <label for="filtro-outros">Infatil</label>
                    </div>
                    <div class="filtro-item">
                        <input type="checkbox" id="filtro-outros" name="categoria" value="Beleza">
                        <label for="filtro-outros">Beleza</label>
                    </div>
                    <div class="filtro-item">
                        <input type="checkbox" id="filtro-outros" name="categoria" value="Higiene">
                        <label for="filtro-outros">Higiene</label>
                    </div>


                </fieldset>

                <div class="anuncio">
                        <img class="img-anuncio" src="img/propaganda_1.jpg" alt="">
                        <img class="img-anuncio" src="img/prpaganda_2.jpg" alt="">
                </div>
            </div> <!-- FIM DE FILTRO -->

    
<!-- PRODUTOS -->
            <div class="produtos">
                
           
        
   
    <script>
const container = document.querySelector('.produtos');

function addProduto(img, nome, descricao, preco, id) {
    const container = document.querySelector('.produtos'); // Verifique se o nome da classe está certo
    if (!container) return; // Evita erro se o container não existir

    const produto = document.createElement('article');
    produto.classList.add('produto-card');
    produto.innerHTML = `
        <div class="produto-card__imagem">
            <img src="${img}" alt="${nome}" class="produto-card__img" loading="lazy"/>
        </div>
        <div class="produto-card__info">
            <h2 class="produto-card__nome">${nome}</h2>
            <p class="produto-card__descricao">${descricao}</p>
            <span class="produto-card__preco-valor">${preco}</span>
           
        </div>
    `;
    container.appendChild(produto);
}
<?php
$pesquisa="SELECT id_produto, nome, descricao, preco, imagem FROM produtos WHERE id_produto IN (5, 6, 7, 8)"; 
$resultado=mysqli_query($db, $pesquisa);

while($linha=mysqli_fetch_assoc($resultado)) {
   $nome = addslashes($linha['nome']);
   $descricao = addslashes($linha['descricao']);
   $preco = number_format($linha['preco'], 2, ',', '.');
   $img = "img/produtos/" . $linha['imagem'];
    echo "addProduto('$img', '$nome', '$descricao', 'R$ $preco'); \n";


}
?>

<?php
$pesquisa="SELECT id_produto, nome, descricao, preco, imagem FROM produtos WHERE id_produto IN (9, 10, 11, 12)"; 
$resultado=mysqli_query($db, $pesquisa);

while($linha=mysqli_fetch_assoc($resultado)) {
   $nome = addslashes($linha['nome']);
   $descricao = addslashes($linha['descricao']);
   $preco = number_format($linha['preco'], 2, ',', '.');
   $img = "img/produtos/" . $linha['imagem'];
    echo "addProduto('$img', '$nome', '$descricao', 'R$ $preco'); \n";


}
?>

<?php
$pesquisa="SELECT id_produto, nome, descricao, preco, imagem FROM produtos WHERE id_produto IN (13, 14, 15, 16)"; 
$resultado=mysqli_query($db, $pesquisa);

while($linha=mysqli_fetch_assoc($resultado)) {
   $nome = addslashes($linha['nome']);
   $descricao = addslashes($linha['descricao']);
   $preco = number_format($linha['preco'], 2, ',', '.');
   $img = "img/produtos/" . $linha['imagem'];
    echo "addProduto('$img', '$nome', '$descricao', 'R$ $preco'); \n";


}
?>
<?php
$pesquisa="SELECT id_produto, nome, descricao, preco, imagem FROM produtos WHERE id_produto IN (17, 18, 19, 20)"; 
$resultado=mysqli_query($db, $pesquisa);

while($linha=mysqli_fetch_assoc($resultado)) {
   $nome = addslashes($linha['nome']);
   $descricao = addslashes($linha['descricao']);
   $preco = number_format($linha['preco'], 2, ',', '.');
   $img = "img/produtos/" . $linha['imagem'];
    echo "addProduto('$img', '$nome', '$descricao', 'R$ $preco'); \n";


}
?>









    </script>
     </div>
     </div>
    </div>

<!-- FOOTER -->
<footer>
        <div class="footer-container">
            <div class="footer-contacts">
                <img src="img/logo.png" alt="Logo" class="logotipo">
                <div class="footer-socialmidia">
                    <a href="#" class="footer-link" id="instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#" class="footer-link" id="github">
                        <i class="fa-brands fa-github"></i>
                    </a>

                    <a href="#" class="footer-link" id="whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <ul class="footer-list">
                <li>
                    <h3>Institucional</h3>
                </li>
                <li>
                    <a href="#" class="footer-link">Sobre nós</a>
                </li>
                <li>
                    <a href="#" class="footer-link">Nossas Bulas de A à Z</a>
                </li>
                <li>
                    <a href="#" class="footer-link">Todas as Marcas</a>
                </li>
            </ul>

            <ul class="footer-list">
                <li>
                    <h3>Atendimento</h3>
                </li>
                <li>
                    <a href="#" class="footer-link">Atendimento por Email</a>
                </li>
                <li>
                    <a href="#" class="footer-link">FAQ - Perguntas frequentes</a>
                </li>
            </ul>

            <div class="footer-feedback">
                <h3>Feedback</h3>
                <p>Deixe aqui a sua avaliação e sugestões de melhorias para nosso site.</p>

                <div class="input-group">
                    <input type="email">
                    <button>
                        <i class="fa-regular fa-envelope"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="footer-copyright">
            &#169 FarmaSync 2026
            <br>
            Consulte sempre um médico antes de usar qualquer medicamento.
        </div>
</footer>
</body>
</html>