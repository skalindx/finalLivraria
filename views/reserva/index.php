<?php
require "../../autoload.php";

$dao = new ReservaDAO();
?>

<!doctype html>
<html lang="pt-br" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gerenciamento de Reservas</title>
    <script src="../../js/color-modes.js"></script>
    <link href="../../css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="../../css/dashboard.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600&family=Bitter:wght@400;500&display=swap" rel="stylesheet">
    <style>
      :root{--bege:#f3ebe1;--bege2:#e8dccd;--areia:#b9a58f;--cafe:#35302b;--cafe2:#5a4f45;--creme:#fbf7f2;--ouro:#d9c2a3;}
      body{background:var(--bege)!important;color:var(--cafe);font-family:'Bitter',Georgia,serif;}
      h1,h2,h3,.h2{font-family:'Fraunces',Georgia,serif;font-weight:600;color:var(--cafe);letter-spacing:-.01em;}
      .navbar.bg-dark{background:var(--cafe)!important;box-shadow:none!important;}
      .navbar-brand{color:var(--ouro)!important;font-family:'Fraunces',serif;}
      .sidebar,.sidebar .offcanvas-md{background:var(--bege2)!important;border-color:var(--ouro)!important;}
      .sidebar .nav-link{color:var(--cafe2)!important;border-radius:999px;margin:2px 8px;transition:.2s;}
      .sidebar .nav-link:hover,.sidebar .nav-link.active{background:var(--areia);color:var(--cafe)!important;}
      main .border-bottom{border-color:var(--ouro)!important;}
      .btn-novo{display:inline-flex;align-items:center;gap:.5rem;background:var(--cafe);color:var(--ouro);padding:.75rem 1.75rem;border-radius:999px;text-decoration:none;transition:.2s;}
      .btn-novo:hover{background:var(--cafe2);color:var(--creme);transform:translateY(-1px);}
      .table-wrap{background:var(--creme);border-radius:1.25rem;padding:1rem 1.25rem;box-shadow:0 10px 30px -18px rgba(53,48,43,.35);}
      .table{--bs-table-bg:transparent;--bs-table-hover-bg:var(--bege);color:var(--cafe);margin:0;}
      .table th{font-family:'Fraunces',serif;font-weight:500;color:var(--cafe2);border-bottom:2px solid var(--ouro)!important;}
      .table td{border-color:var(--bege2);vertical-align:middle;}
      .btn-icone{display:inline-flex;align-items:center;justify-content:center;width:2.25rem;height:2.25rem;border-radius:50%;background:var(--bege2);color:var(--cafe);text-decoration:none;transition:.2s;margin-right:.25rem;}
      .btn-icone:hover{background:var(--cafe);color:var(--ouro);}
      .btn-icone.excluir:hover{background:#9c5b4b;color:var(--creme);}
      .btn-bd-primary{--bs-btn-bg:var(--cafe)!important;--bs-btn-border-color:var(--cafe)!important;--bs-btn-hover-bg:var(--cafe2)!important;--bs-btn-hover-border-color:var(--cafe2)!important;--bs-btn-color:var(--ouro)!important;border-radius:999px;}
    </style>
  </head>
  <body>
    
    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
      <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Locadora em Classe</a>
    </header>
    <div class="container-fluid">
      <div class="row">
        <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
          <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu">
            <?php include "../menu/navbar.php" ?>
          </div>
        </div>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Gerenciamento de Reservas</h1>
          </div>
          <p>
            <a class="btn-novo" href="create.php"><i class="bi bi-plus-lg"></i> Nova Reserva</a>
          </p>
          <div class="table-responsive small table-wrap">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>ID Reserva</th>
                  <th>Usuário</th>
                  <th>Livro</th>
                  <th>Data da Reserva</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($dao->read() as $reserva) : ?>
                  <?php
                    $usr = $reserva->getUsuario();
                    $liv = $reserva->getLivro();
                  ?>
                  <tr>
                    <td><?= $reserva->getId() ?></td>
                    <td><?= is_object($usr) ? $usr->getNome() : '' ?></td>
                    <td><?= is_object($liv) ? $liv->getTitulo() : '' ?></td>
                    <td><?= $reserva->getDataReserva() ?></td>
                    <td>
                      <a class="btn-icone" title="Editar" href="edit.php?id=<?= $reserva->getId() ?>">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <a class="btn-icone excluir" title="Excluir" href="destroy.php?id=<?= $reserva->getId() ?>">
                        <i class="bi bi-trash3"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach ?>
              </tbody>
            </table>
          </div>
        </main>
      </div>
    </div>
    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>
  </body>
</html>