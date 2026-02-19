<h2>Produtos</h2>

<a href="index.php?action=criarProduto">Novo Produto</a><br><br>

<ul>
    <?php foreach ($produtos as $p): ?>
        <li>
            <?= $p['nome'] ?> - <?= $p['preco'] ?>
            <a href="index.php?action=editarProduto&id=<?= $p['id'] ?>">Editar</a>
            <a href="index.php?action=excluirProduto&id=<?= $p['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
        </li>
    <?php endforeach; ?>    
</ul>   

