<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Do Aluno(a)</title>
</head>
<body>
    <form action="resultado.php" method="post">
        <label>Nome do aluno(a): </label>
        <input type="text" name="nome" required><br><br>

        <label>Mátrícula: </label>
        <input type="text" name="matricula" required><br><br>

        <label>Nota 1: </label>
        <input type="number" step="0.1" name="nota1" required><br><br>

        <label>Nota 2: </label>
        <input type="number" step="0.1" name="nota2" required><br><br>

        <button type="submit">Calcular Média</button>
    </form>
</body>
</html>