<?php
require "../../autoload.php";

$dao = new LivroDAO();
$categoriaDAO = new CategoriaDAO();

$id = $_GET['id'] ?? null;
$livro = $id ? $dao->find($id) : null;

if (!$livro) {
    header('Location: index.php');
    exit;
}

$categoriaAtualId = is_object($livro->getCategoria())
    ? $livro->getCategoria()->getId()
    : $livro->getCategoria();
?>

<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors" />
    <meta name="generator" content="Astro v5.13.2" />
    <title>Dashboard Template · Bootstrap v5.3</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/dashboard/" />
    <script src="../../js/color-modes.js"></script>
    <link href="../../css/bootstrap.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#35302b" />
    <link href="../../css/dashboard.css" rel="stylesheet" />
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: #0000001a;
        border: solid rgba(0, 0, 0, 0.15);
        border-width: 1px 0;
        box-shadow:
          inset 0 0.5em 1.5em #0000001a,
          inset 0 0.125em 0.5em #00000026;
      }
      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }
      .bi {
        vertical-align: -0.125em;
        fill: currentColor;
      }
      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }
      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
      .btn-bd-primary {
        --bd-violet-bg: #712cf9;
        --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: var(--bd-violet-bg);
        --bs-btn-border-color: var(--bd-violet-bg);
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
        --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
        --bs-btn-active-color: var(--bs-btn-hover-color);
        --bs-btn-active-bg: #5a23c8;
        --bs-btn-active-border-color: #5a23c8;
      }
      .bd-mode-toggle {
        z-index: 1500;
      }
      .bd-mode-toggle .bi {
        width: 1em;
        height: 1em;
      }
      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>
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
      <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Locadora em Classe</a>
      <ul class="navbar-nav flex-row d-md-none">
        <li class="nav-item text-nowrap">
          <button class="nav-link px-3 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch" aria-controls="navbarSearch" aria-expanded="false" aria-label="Toggle search">
            <i class="bi bi-search"></i>
          </button>
        </li>
        <li class="nav-item text-nowrap">
          <button class="nav-link px-3 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
          </button>
        </li>
      </ul>
      <div id="navbarSearch" class="navbar-search w-100 collapse">
        <input class="form-control w-100 rounded-0 border-0" type="text" placeholder="Search" aria-label="Search" />
      </div>
    </header>
    <div class="container-fluid">
      <div class="row">
        <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
          <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="sidebarMenuLabel">Locadora em Classe</h5>
              <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
            </div>

            <?php include "../menu/navbar.php" ?>

          </div>
        </div>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Editar Livro</h1>
          </div>

          <div class="form-card">
            <form action="update.php" method="post">
              <div class="form-group mb-3">
                <label for="titulo">Título</label>
                <input type="text" name="titulo" id="titulo" value="<?= $livro->getTitulo() ?>" class="form-control" required>
              </div>
              <div class="form-group mb-3">
                <label for="ano_publicado">Ano de Publicacao</label>
                <input type="text" name="ano_publicado" id="ano_publicado" value="<?= $livro->getAno_publicado() ?>" class="form-control" required>
              </div>
              <div class="form-group mb-3">
                <label for="quant_disponivel">Quantidade Disponivel</label>
                <input type="number" name="quant_disponivel" id="quant_disponivel" value="<?= $livro->getQuant_disponivel() ?>" class="form-control" required>
              </div>
              <div class="form-group mb-3">
                <label for="id_categoria">Categoria</label>
                <select name="id_categoria" id="id_categoria" class="form-control form-select" required>
                  <option value="">Selecione uma categoria</option>
                  <?php foreach ($categoriaDAO->read() as $categoria) : ?>
                    <option value="<?= $categoria->getId() ?>" <?= ($categoria->getId() == $categoriaAtualId) ? 'selected' : '' ?>>
                      <?= $categoria->getNome() ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="form-group mb-3">
                <label for="editora">Editora</label>
                <textarea name="editora" id="editora" class="form-control" required><?= $livro->getEditora() ?></textarea>
              </div>

              <input type="hidden" name="id" value="<?= $livro->getId() ?>">

              <div class="acoes">
                <input type="reset" value="Limpar" class="btn-claro">
                <input type="submit" value="Salvar" class="btn-salvar">
              </div>
            </form>
          </div>
        </main>
      </div>
    </div>
    <script src="../../js/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.2/dist/chart.umd.js" integrity="sha384-eI7PSr3L1XLISH8JdDII5YN/njoSsxfbrkCTnJrzXt+ENP5MOVBxD+l6sEG4zoLp" crossorigin="anonymous" class="astro-vvvwv3sm"></script>
    <script src="../../js/dashboard.js" class="astro-vvvwv3sm"></script>
  </body>
</html>