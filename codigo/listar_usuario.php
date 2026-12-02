<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Usuários</h2>
    <a href="form_usuario.php">Novo usuário</a> | <a href="home.php">Voltar</a>
    <br><br>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Foto</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ação</th>
        </tr>
        <?php
        $sql = "SELECT * FROM usuarios";
        $resultados = mysqli_query($conexao, $sql);

        while ($linha = mysqli_fetch_array($resultados)) {
            $id = $linha['id'];
            $nome = $linha['nome'];
            $email = $linha['email'];
            $foto = $linha['foto'];

            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td><img src='imagem_usuario/$foto' width='50'></td>";
            echo "<td>$nome</td>";
            echo "<td>$email</td>";
            echo "<td><a href='form_usuario.php?id=$id'>Editar</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>