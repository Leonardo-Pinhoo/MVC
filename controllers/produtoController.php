<?php
require_once __DIR__ . '/../models/Produto.php';
class produtoController {
private $model;
public function __construct(){
$this->model = new Produto();
}
public function listar(){
$produtos = $this->model->listar();
include 'views/produto/listar.php';
}
public function criar(){
include 'views/produto/criar.php';
}
public function salvar($nome,$preco){
$this->model->criar($nome,$preco);
header("Location: index.php");
}
public function editar($id){
$usuario = $this->model->buscar($id);
include 'views/produto/editar.php';
}
public function atualizar($id,$nome,$preco){
$this->model->atualizar($id,$nome,$preco);
header("Location: index.php");
}
public function excluir($id){
$this->model->excluir($id);
header("Location: index.php");
}
}