<?php
require_once "conexao.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$novo_nome = $_POST['foto_atual'];

if ($_FILES['foto']['name'] != "") {
    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "imagem_usuario/" . $novo_nome;
    move_uploaded_file($caminho_temporario, $caminho_destino);
}

if ($id == 0) {
    $senha_nova = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nome, email, senha, foto) VALUES ('$nome', '$email', '$senha_nova', '$novo_nome')";
    mysqli_query($conexao, $sql);
    header("Location: index.php");
} else {
    if ($senha != "") {
        $senha_nova = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha_nova', foto = '$novo_nome' WHERE id = $id";
    } else {
        $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', foto = '$novo_nome' WHERE id = $id";
    }
    mysqli_query($conexao, $sql);
    header("Location: listar_usuarios.php");
}
?>
