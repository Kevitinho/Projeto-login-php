<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class ="container">
        <h2>Login</h2>
        <form action = "check.php" method ="POST">

        <label for="user">Login</label>
        <input type="text"  name = "user"><br>

        <label for="password">Senha</label>
        <input type="password"  name = "password">

        <button type = "submit">Entrar</button>
    </form>         
    </div>
</body>
</html>