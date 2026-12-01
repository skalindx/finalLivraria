<?php
    require "../../autoload.php";

    //Instanciar
    $categoria = new Categoria();

    //definir
    $categoria->setNome($_POST['nome']);
    $categoria->setDescricao($_POST['descricao']);
    $categoria->setId($_POST['id']);

    //cliente dao
    $dao = new CategoriaDAO();

    //invocar
    $dao->update($categoria);

    //redirecionar
    header('Location: index.php');

?>