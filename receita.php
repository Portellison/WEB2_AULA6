<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Receita</title>
</head>
<body>
    <h2>Nova Receita</h2>
    <form action="salvar.php" method="POST" enctype="multipart/form-data">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Ingredientes:</label><br>
        <textarea name="ingredientes" rows="5" required></textarea><br><br>

        <label>Modo de preparo:</label><br>
        <textarea name="modo_preparo" rows="5" required></textarea><br><br>

        <label>Foto:</label><br>
        <input type="file" name="foto" accept="image/*" required><br><br>

        <button type="submit">Salvar Receita</button>
    </form>
</body>
</html>