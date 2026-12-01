<?php
    //autoload
    require "../../autoload.php";
    //bean
    $autor = new autor();

    //definir valores dos atributos form
    $autor->setNome($_POST['nome']);
    $autor->setIdade($_POST['idade']);
    $autor->setNacionalidade($_POST['nacionalidade']);

    //dao
    $dao = new AutorDAO();

    //invocar
    $dao->create($autor);

    //redirecionar index(comentar quando não funcionar)
     header('Location: index.php');
