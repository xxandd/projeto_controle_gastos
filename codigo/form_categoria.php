<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id = 0;
$nome = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM categorias WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);

    if ($categoria = mysqli_fetch_array($resultado)) {
        $nome = $categoria['nome'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Categoria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastro / Edição de Categoria</h2>
    <form action="salvar_categoria.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        Nome da Categoria: <br>
        <input type="text" name="nome" value="<?php echo $nome; ?>" required> <br><br>

        <input type="submit" value="Salvar">
        <a href="home.php">Voltar</a>
    </form>
</body>
</html>