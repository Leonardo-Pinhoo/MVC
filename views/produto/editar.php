<h2>Editar Produtos</h2>

<form action="index.php?action=atualizarProduto" method="post">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
    Nome: <input name="nome" value="<?= $usuario['nome'] ?>" required><br><br>
    Preço: <input name="preco" value="<?= $usuario['preco'] ?>" required><br><br>
    <button>Atualizar</button>  
</form>
