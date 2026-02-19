<?php
require_once 'controllers/UsuarioController.php';
require_once 'controllers/produtoController.php';
$controller = new UsuarioController();
$control = new produtoController();
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';
$action = isset($_GET['action']) ? $_GET['action'] : 'listarProduto';

if ($acao == 'listar'){
    $controller->listar();
}
if ($acao == 'criar') {
    $controller->criar();
}
if ($acao == 'salvar') {
    $controller->salvar($_POST['nome'], $_POST['email']);
}
if ($acao == 'editar') {
    $controller->editar($_GET['id']);
}
if ($acao == 'atualizar') {
    $controller->atualizar($_POST['id'], $_POST['nome'], $_POST['email']);
}
if ($acao == 'excluir') {
    $controller->excluir($_GET['id']);
}

if ($action == 'listarProduto') {
    $control->listar();
}
if ($action == 'criarProduto') {
    $control->criar();
}
if ($action == 'salvarProduto') {
    $control->salvar($_POST['nome'], $_POST['preco']);
}
if ($action == 'editarProduto') {
    $control->editar($_GET['id']);
}
if ($action == 'atualizarProduto') {
    $control->atualizar($_POST['id'], $_POST['nome'], $_POST['preco']);
}
if ($action == 'excluirProduto') {
    $control->excluir($_GET['id']);
}
