<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Controle de Gastos - Login</h2>
    <form action="verificar_login.php" method="post">
        E-mail: <br>
        <input type="text" name="email"> <br><br>
        Senha: <br>
        <input type="password" name="senha"> <br><br>

        <input type="submit" value="Logar">
        <a href="form_usuario.php">Não tem conta? Crie agora!</a>
    </form>
</body>
</html>
