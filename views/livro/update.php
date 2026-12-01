<?php
require "../../autoload.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$livro = new Livro();
$livro->setId($_POST['id']);
$livro->setTitulo($_POST['titulo']);
$livro->setAno_publicado($_POST['ano_publicado']);
$livro->setQuant_disponivel($_POST['quant_disponivel']);
$livro->setEditora($_POST['editora']);

$categoria = new Categoria();
$categoria->setId($_POST['id_categoria']);
$livro->setCategoria($categoria);

$dao = new LivroDAO();
$dao->update($livro);

header('Location: index.php');
exit;