<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Receita</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Receita</h1>
        
        <form method="post" action="index.php?rota=editar&id=<?= $receita->getId() ?>">
            <div class="campo">
                <label for="nome">Nome da Receita:</label>
                <input type="text" 
                       name="nome" 
                       id="nome" 
                       value="<?= htmlspecialchars($receita->getNome()) ?>" 
                       required>
            </div>

            <div class="campo">
                <label for="ingredientes">Ingredientes:</label>
                <textarea name="ingredientes" 
                          id="ingredientes" 
                          rows="5" 
                          required><?= htmlspecialchars($receita->getIngredientes()) ?></textarea>
                <small>Separe cada ingrediente com vírgula ou em uma nova linha</small>
            </div>

            <div class="campo">
                <label for="modo_preparo">Modo de Preparo:</label>
                <textarea name="modo_preparo" 
                          id="modo_preparo" 
                          rows="8" 
                          required><?= htmlspecialchars($receita->getModoPreparo()) ?></textarea>
                <small>Descreva o passo a passo da receita</small>
            </div>

            <div class="botoes">
                <button type="submit" class="btn-salvar">Salvar Alterações</button>
                <a href="index.php?rota=home" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>