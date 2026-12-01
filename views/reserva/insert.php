<?php
require "../../autoload.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}

$reserva = new Reserva();
$reserva->setDataReserva($_POST['data_reserva']);

$usuario = new Usuario();
$usuario->setId($_POST['usuario_id_usuario']);
$reserva->setUsuario($usuario);

$livro = new Livro();
$livro->setId($_POST['livro_id_livro']);
$reserva->setLivro($livro);

$dao = new ReservaDAO();
$dao->create($reserva);

header('Location: index.php');
exit;