<h1>Minhas Receitas</h1>
<a href="index.php?rota=cadastrar">Nova Receita</a>

<?php foreach ($receitas as $receita): ?>
    <div>
        <h2><?= htmlspecialchars($receita->getNome()) ?></h2>
        <p><strong>Ingredientes:</strong> <?= nl2br(htmlspecialchars($receita->getIngredientes())) ?></p>
        <p><strong>Modo de preparo:</strong> <?= nl2br(htmlspecialchars($receita->getModoPreparo())) ?></p>
        <a href="index.php?rota=editar&id=<?= $receita->getId() ?>">Editar</a>
        <a href="index.php?rota=deletar&id=<?= $receita->getId() ?>" onclick="return confirm('Tem certeza?')">Deletar</a>
    </div>
<?php endforeach; ?>