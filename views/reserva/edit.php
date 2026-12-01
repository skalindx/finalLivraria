<?php
require "../../autoload.php";

$daoReserva = new ReservaDAO();
$daoUsuario = new UsuarioDAO();
$daoLivro = new LivroDAO();

$id = $_GET['id'] ?? null;
$reserva = $id ? $daoReserva->find($id) : null;

if (!$reserva) {
    header('Location: index.php');
    exit;
}

$usuarioAtualId = is_object($reserva->getUsuario())
    ? $reserva->getUsuario()->getId()
    : $reserva->getUsuario();

$livroAtualId = is_object($reserva->getLivro())
    ? $reserva->getLivro()->getId()
    : $reserva->getLivro();
?>

<!doctype html>
<html lang="pt-br" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Editar Reserva</title>
    <script src="../../js/color-modes.js"></script>
    <link href="../../css/bootstrap.min.css" rel="stylesheet" />
    <link href="../../css/dashboard.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
    <style>
      .form-card{background:var(--creme);border-radius:1.25rem;padding:2rem;max-width:640px;box-shadow:0 10px 30px -18px rgba(53,48,43,.35);}
      .form-card .form-group{margin-bottom:1.25rem;}
      .form-card label{font-family:'Fraunces',serif;color:var(--cafe2);margin-bottom:.4rem;display:block;}
      .form-card .form-control{background:var(--bege);border:1px solid var(--bege2);border-radius:999px;padding:.7rem 1.2rem;color:var(--cafe);}
      .form-card .form-control:focus{border-color:var(--areia);box-shadow:0 0 0 .2rem rgba(185,165,143,.35);background:var(--creme);}
      .acoes{display:flex;gap:.75rem;margin-top:1.5rem;}
      .btn-claro{background:transparent;border:1.5px solid var(--areia);color:var(--cafe2);padding:.7rem 1.75rem;border-radius:999px;transition:.2s;}
      .btn-claro:hover{background:var(--bege2);color:var(--cafe);}
      .btn-salvar{background:var(--cafe);border:none;color:var(--ouro);padding:.7rem 2rem;border-radius:999px;transition:.2s;}
      .btn-salvar:hover{background:var(--cafe2);color:var(--creme);}
      .form-card textarea.form-control{border-radius:1rem;min-height:90px;}
      .form-card select.form-control{padding-right:2.5rem;}
    </style>
  </head>
  <body>
    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
      <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Livraria</a>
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
            <h1 class="h2">Editar Reserva</h1>
          </div>
          <div class="form-card">
            <form action="update.php" method="post">
              <input type="hidden" name="id" value="<?= $reserva->getId() ?>">
              <div class="form-group mb-3">
                <label for="usuario_id_usuario">Usuário</label>
                <select name="usuario_id_usuario" id="usuario_id_usuario" class="form-control form-select" required>
                  <option value="">Selecione um usuário</option>
                  <?php foreach ($daoUsuario->read() as $usuario) : ?>
                    <option value="<?= $usuario->getId() ?>" <?= ($usuario->getId() == $usuarioAtualId) ? 'selected' : '' ?>>
                      <?= $usuario->getNome() ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="form-group mb-3">
                <label for="livro_id_livro">Livro</label>
                <select name="livro_id_livro" id="livro_id_livro" class="form-control form-select" required>
                  <option value="">Selecione um livro</option>
                  <?php foreach ($daoLivro->read() as $livro) : ?>
                    <option value="<?= $livro->getId() ?>" <?= ($livro->getId() == $livroAtualId) ? 'selected' : '' ?>>
                      <?= $livro->getTitulo() ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="form-group mb-3">
                <label for="data_reserva">Data da Reserva</label>
                <input type="date" name="data_reserva" id="data_reserva" value="<?= $reserva->getDataReserva() ?>" class="form-control" required>
              </div>
              <div class="acoes">
                <input type="reset" value="Limpar" class="btn-claro">
                <input type="submit" value="Salvar" class="btn-salvar">
                <a href="index.php" class="btn-claro text-decoration-none"><i class="bi bi-arrow-left"></i> Voltar</a>
              </div>
            </form>
          </div>
        </main>
      </div>
    </div>
    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>
  </body>
</html>