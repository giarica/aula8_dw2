<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recebe dados do usuário</title>
</head>
<body>

    <form action="salva_usuario.php" method="post">
        <label for="">Nome:</label>
        <input type="text" name="nome"><br>
        <label for="">E-mail:</label>
        <input type="email" name="email"><br>
        <label for="">Senha:</label>
        <input type="password" name="senha"><br>
        <input type="submit" value="Cadastrar">
    </form>

</body>
</html>