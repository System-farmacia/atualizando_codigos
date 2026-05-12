
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/pesquisa.css">
    <title>Pesquisa</title>
</head>
<body>


<?php 
include("db.php");
$termo = isset($_GET['busca']) ? $_GET['busca'] : '';
if(!$termo == ''){
$sql = "SELECT * FROM produtos WHERE nome LIKE ? or categoria_id IN (SELECT categoria_id FROM produtos WHERE nome LIKE ?);";
$stmt = $db->prepare($sql);
$busca = "%" . $termo . "%";
$stmt->bind_param("ss", $busca, $busca);
$stmt->execute();
$resultado = $stmt->get_result(); // Obtém o resultado da consulta
if ($resultado->num_rows > 0) {
        echo "<h2 style ='padding : 20px;'>Resultados para " . $termo . " :</h2>";
        echo "<div class='vitrine-produtos'>";
        while ($row = $resultado->fetch_assoc()) {
            $classe_destaque = (stripos($row['nome'], $termo) !== false) ? "destaque" : ""; // se o nome do produto contém o termo de busca, então o proprio código faz meio que uma automação de classes e para o valor achado ele o coloca como : 'card-produto destaque' e para os outros ele coloca como 'card-produto' sem o destaque.

echo "
<div class='card-produto $classe_destaque'>
    " . ($classe_destaque ? "<div class='selo-destaque'>Melhor Correspondência</div>" : "") . "
    
    <div class='produto-header'>
        <img src='img/produtos/" . $row["imagem"] . "' alt='" . $row["nome"] . "'>
    </div>
    
    <div class='produto-body'>
        <h3>" . $row["nome"] . "</h3>
        <p>" . $row["descricao"] . "</p>
        <div class='preco'>R$ " . number_format($row["preco"], 2, ',', '.') . "</div>
    </div>
    
    <div class='produto-footer'>
        <a href='adicionar.php?id_produto=" . $row["id_produto"] . "' class='btn-carrinho'>Adicionar</a>
    </div>
</div>";
        }
        echo "</div>";
    } else {
        echo "Nenhum medicamento encontrado.";
    }
}


?>
    
</body>
</html>