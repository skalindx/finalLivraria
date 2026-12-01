<?php
require "../../autoload.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $dao = new ReservaDAO();
    $dao->destroy($id);
}

header('Location: index.php');
exit;