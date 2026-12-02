<?php
$servidor = "db";
$usuario = "root";
$password = "123";
$banco = "controle_gastos";

$conexao = mysqli_connect($servidor, $usuario, $password, $banco);
mysqli_set_charset($conexao, "utf8mb4");
?>
