<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id = $_POST['id'];
$descricao = $_POST['descricao'];
$valor = $_POST['valor'];
$data_gasto = $_POST['data_gasto'];
$categoria_id = $_POST['categoria_id'];
$usuario_id = $_SESSION['idusuario'];

if ($id == 0) {
    $sql = "INSERT INTO despesas (descricao, valor, data_gasto, usuario_id, categoria_id) VALUES ('$descricao', '$valor', '$data_gasto', $usuario_id, $categoria_id)";
} else {
    $sql = "UPDATE despesas SET descricao = '$descricao', valor = '$valor', data_gasto = '$data_gasto', categoria_id = $categoria_id WHERE id = $id";
}

mysqli_query($conexao, $sql);
header("Location: listar_despesa.php");
?>
