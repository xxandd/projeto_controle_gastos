<?php
require_once "verificar_sessao.php";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pesquisa de Despesas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Pesquisa de Despesas</h2>

    <form action="pesquisar_despesa.php">
        Descrição: <br>
        <input type="text" name="valor" value="<?php echo $valor; ?>">
        <br><br>
        <input type="submit" value="Pesquisar">

        <br><br>
        <a href="home.php">Voltar...</a>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = "%" . $_GET['valor'] . "%";

            require_once "conexao.php";

            $sql = "SELECT * FROM despesas WHERE descricao LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "s", $valor);
            mysqli_stmt_execute($comando);
            $despesas = mysqli_stmt_get_result($comando);

            while ($despesa = mysqli_fetch_array($despesas)) {
    ?>
                <div>
                    <p>Descrição: <?php echo $despesa['descricao']; ?></p>
                    <p>Valor: R$ <?php echo $despesa['valor']; ?></p>
                    <p>Data: <?php echo $despesa['data_gasto']; ?></p>
                    <a href="form_despesa.php?id=<?php echo $despesa['id']; ?>">Editar</a>
                </div>
    <?php
            }
        } else {
    ?>
            <p>Digite algo para pesquisar</p>
    <?php
        }
    } else {
    ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
</body>
</html>
