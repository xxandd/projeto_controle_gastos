<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Despesas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Despesas</h2>
    <a href="form_despesa.php">Nova despesa</a> 
    <a href="pesquisar_despesa.php">Pesquisar</a> 
    <a href="home.php">Voltar</a>

    <?php
    $sql = "SELECT despesas.id, despesas.descricao, despesas.valor, despesas.data_gasto, usuarios.nome AS usuario_nome, categorias.nome AS categoria_nome
            FROM despesas, usuarios, categorias
            WHERE despesas.usuario_id = usuarios.id
            AND despesas.categoria_id = categorias.id;";

    $resultados = mysqli_query($conexao, $sql);

    while ($linha = mysqli_fetch_array($resultados)) {
        $id = $linha['id'];
        $descricao = $linha['descricao'];
        $valor = $linha['valor'];
        $data_gasto = $linha['data_gasto'];
        $usuario_nome = $linha['usuario_nome'];
        $categoria_nome = $linha['categoria_nome'];

        echo "<div>";
        echo "<p><strong>$descricao</strong> - R$ $valor ($data_gasto)</p>";
        echo "<p>Categoria: $categoria_nome | Usuário: $usuario_nome</p>";
        echo "<a href='form_despesa.php?id=$id'>Editar</a>";
        echo "</div>";
    }
    ?>
</body>
</html>
