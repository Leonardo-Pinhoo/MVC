<h2>Editar Usuário</h2>

<form action="index.php?acao=atualizar" method="post">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
    Nome: <input name="nome" value="<?= $usuario['nome'] ?>" required><br><br>
    Email: <input name="email" value="<?= $usuario['email'] ?>" required><br><br>
    <button>Atualizar</button>  
</form>