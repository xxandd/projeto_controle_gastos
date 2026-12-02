<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Categorias</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Categorias</h2>
    <a href="form_categoria.php">Nova categoria</a> | <a href="home.php">Voltar</a>
    <br><br>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ação</th>
        </tr>
        <?php
        $sql = "SELECT * FROM categorias";
        $resultados = mysqli_query($conexao, $sql);

        while ($linha = mysqli_fetch_array($resultados)) {
            $id = $linha['id'];
            $nome = $linha['nome'];

            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>$nome</td>";
            echo "<td><a href='form_categoria.php?id=$id'>Editar</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>