<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id = 0;
$descricao = "";
$valor = "";
$data_gasto = "";
$categoria_id = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM despesas WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);

    if ($despesa = mysqli_fetch_array($resultado)) {
        $descricao = $despesa['descricao'];
        $valor = $despesa['valor'];
        $data_gasto = $despesa['data_gasto'];
        $categoria_id = $despesa['categoria_id'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Despesa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastro / Edição de Despesa</h2>
    <form action="salvar_despesa.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        Descrição: <br>
        <input type="text" name="descricao" value="<?php echo $descricao; ?>" required> <br><br>

        Valor: <br>
        <input type="text" name="valor" value="<?php echo $valor; ?>" required> <br><br>

        Data: <br>
        <input type="date" name="data_gasto" value="<?php echo $data_gasto; ?>" required> <br><br>

        Categoria: <br>
        <select name="categoria_id">
            <?php
            $sql_cat = "SELECT * FROM categorias";
            $res_cat = mysqli_query($conexao, $sql_cat);
            while ($cat = mysqli_fetch_array($res_cat)) {
                $sel = ($cat['id'] == $categoria_id) ? "selected" : "";
                echo "<option value='" . $cat['id'] . "' $sel>" . $cat['nome'] . "</option>";
            }
            ?>
        </select> <br><br>

        <input type="submit" value="Salvar">
        <a href="home.php">Voltar</a>
    </form>
</body>
</html>