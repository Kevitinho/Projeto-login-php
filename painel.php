<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculo imc</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="imc.php" method = "POST">
        <label for="peso">Peso</label>
        <input type="number" name = "peso" step = "0.01"><br>

        <label for="altura">Altura</label>
        <input type="number" name ="altura" step = "0.01">

        <div><?= htmlspecialchars($_GET['m'] ?? '') ?></div>

        <button type = "submit">Calcular</button>
    </form>
</body>
</html>