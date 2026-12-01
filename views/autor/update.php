<?php
    require "../../autoload.php";

    //Instanciar
    $autor = new Autor();

    //definir
    $autor->setNome($_POST['nome']);
    $autor->setIdade($_POST['idade']);
    $autor->setNacionalidade($_POST['nacionalidade']);
    $autor->setId($_POST['id']);

    //cliente dao
    $dao = new AutorDAO();

    //invocar
    $dao->update($autor);

    //redirecionar
    header('Location: index.php');

?>