<?php
require_once 'conexao.php';

$mensagem = "";
$tipo_mensagem = "sucesso";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $categoria = trim($_POST['categoria']);
    $preco = str_replace(',', '.', trim($_POST['preco']));
    $descricao = trim($_POST['descricao']);
    $quantidade = intval($_POST['quantidade_vendida']);