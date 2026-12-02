<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id = $_POST['id'];
$nome = $_POST['nome'];

if ($id == 0) {
    $sql = "INSERT INTO categorias (nome) VALUES ('$nome')";
} else {
    $sql = "UPDATE categorias SET nome = '$nome' WHERE id = $id";
}

mysqli_query($conexao, $sql);
header("Location: listar_categoria.php");
?>
