<?php
    //autoload
    require "../../autoload.php";
    //bean
    $categoria = new categoria();

    //definir valores dos atributos form
    $categoria->setNome($_POST['nome']);
    $categoria->setDescricao($_POST['descricao']);

    //dao
    $dao = new CategoriaDAO();

    //invocar
    $dao->create($categoria);

    //redirecionar index(comentar quando não funcionar)
     header('Location: index.php');
