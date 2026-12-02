
<?php
require_once "conexao.php";

$id = 0;
$nome = "";
$email = "";
$foto = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);

    if ($usuario = mysqli_fetch_array($resultado)) {
        $nome = $usuario['nome'];
        $email = $usuario['email'];
        $foto = $usuario['foto'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastro / Edição de Usuário</h2>
    <form action="salvar_usuario.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="hidden" name="foto_atual" value="<?php echo $foto; ?>">

        Nome: <br>
        <input type="text" name="nome"> <br><br>
        E-mail: <br>
        <input type="text" name="email"> <br><br>
        Senha: <br>
        <input type="password" name="senha"> <br><br>
        Foto: <br>
        <input type="file" name="foto"> <br><br>

        <input type="submit" value="Salvar">
        <a href="home.php">Voltar</a>
    </form>
</body>
</html>