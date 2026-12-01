<!doctype html>
<html lang="pt-br" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Página inicial do sistema de locadora de livros: catálogo, reservas e acervo em um só lugar." />
    <title>Livraria · Página inicial</title>
    <meta name="theme-color" content="#35302b" />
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
      .btn-claro{display:inline-flex;align-items:center;gap:.5rem;background:transparent;color:var(--cafe);padding:.75rem 1.75rem;border-radius:999px;text-decoration:none;border:1px solid var(--areia);transition:.2s;}
      .btn-claro:hover{background:var(--bege2);border-color:var(--cafe2);}

      /* ---- página inicial ---- */
      .hero{background:var(--creme);border-radius:1.75rem;padding:2.5rem;box-shadow:0 24px 60px -34px rgba(53,48,43,.5);}
      .selo{display:inline-block;background:var(--bege2);color:var(--cafe2);border-radius:999px;padding:.35rem 1rem;font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;}
      .hero h1{font-size:clamp(2rem,4vw,3.1rem);line-height:1.08;margin:1rem 0;}
      .hero p.lead{font-size:1.05rem;color:var(--cafe2);max-width:34rem;}
      .foto{position:relative;border-radius:1.5rem;min-height:300px;background:linear-gradient(145deg,var(--bege2),var(--areia));display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.5rem;color:var(--cafe2);border:1px dashed var(--areia);overflow:hidden;}
      .foto i{font-size:2.5rem;color:var(--cafe);}
      .foto span{font-size:.85rem;letter-spacing:.05em;}
      .foto img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;border-radius:1.5rem;}
      .foto.pequena{min-height:220px;}
      .secao{margin-top:3.5rem;}
      .secao h2{font-size:1.75rem;margin-bottom:.5rem;}
      .secao p{color:var(--cafe2);max-width:42rem;}
      .card-suave{background:var(--creme);border:1px solid var(--bege2);border-radius:1.25rem;padding:1.5rem;height:100%;transition:.2s;}
      .card-suave:hover{transform:translateY(-3px);box-shadow:0 20px 40px -28px rgba(53,48,43,.6);}
      .card-suave h3{font-size:1.15rem;margin-bottom:.5rem;}
      .card-suave p{font-size:.95rem;color:var(--cafe2);margin:0;}
      .icone-suave{width:3rem;height:3rem;border-radius:50%;background:var(--bege2);display:flex;align-items:center;justify-content:center;color:var(--cafe);font-size:1.25rem;margin-bottom:1rem;}
      .passo{background:var(--bege2);border-radius:1.25rem;padding:1.5rem;height:100%;}
      .passo .num{font-family:'Fraunces',serif;font-size:1.6rem;color:var(--cafe);line-height:1;}
      .passo h3{font-size:1.1rem;margin:.75rem 0 .35rem;}
      .passo p{font-size:.95rem;color:var(--cafe2);margin:0;}
      .rodape{border-top:1px solid var(--ouro);margin-top:4rem;padding:1.5rem 0 2rem;color:var(--cafe2);font-size:.9rem;}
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

          <!-- APRESENTAÇÃO -->
          <section class="hero mt-4">
            <div class="row align-items-center g-4">
              <div class="col-lg-6">
                <span class="selo">Locadora de livros</span>
                <h1>Histórias que cabem na sua rotina</h1>
                <p class="lead">
                  Aqui você encontra o acervo da livraria, reserva o título que quer
                  ler e acompanha tudo o que já retirou. Um lugar só para cuidar das
                  suas leituras.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                  <a class="btn-novo" href="../livro/index.php">
                    <i class="bi bi-book"></i> Ver catálogo
                  </a>
                  <a class="btn-claro" href="../reserva/create.php">
                    <i class="bi bi-calendar-plus"></i> Fazer reserva
                  </a>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="foto">
                  <i class="bi bi-image"></i>
              
                  
                  <img src="../../config/foto1.avif" >
                
                </div>
              </div>
            </div>
          </section>

          <!-- SOBRE O SITE -->
          <section class="secao">
            <div class="row align-items-center g-4">
              <div class="col-lg-6">
                <h2>Sobre o site</h2>
                <p>
                  O site é a parte visível de um sistema de locadora desenvolvido em
                  Java, orientado a objetos, como demonstração para a turma de INF 4
                  do ano de 2026.
                </p>
                <p>
                  Todo o acesso a dados segue o padrão DAO (Data Access Object), o que
                  mantém a regra de negócio separada da consulta ao banco. O resultado
                  é um catálogo organizado, com livros, autores, categorias e reservas
                  conversando entre si.
                </p>
              </div>
              <div class="col-lg-6">
                <div class="foto pequena">
                  <i class="bi bi-journals"></i>
          
                 
                  <img src="../../config/foto2.jpg">
              
                </div>
              </div>
            </div>
          </section>

          <!-- O QUE DÁ PARA FAZER -->
          <section class="secao">
            <h2>O que dá para fazer por aqui</h2>
            <p class="mb-4">Cada área do menu cuida de uma parte do acervo.</p>
            <div class="row g-3">
              <div class="col-md-6 col-xl-3">
                <div class="card-suave">
                  <div class="icone-suave"><i class="bi bi-book"></i></div>
                  <h3>Catálogo</h3>
                  <p>Os livros cadastrados com título, editora e categoria.</p>
                </div>
              </div>
              <div class="col-md-6 col-xl-3">
                <div class="card-suave">
                  <div class="icone-suave"><i class="bi bi-calendar-check"></i></div>
                  <h3>Reservas</h3>
                  <p>Guarde um título antes de ele sair da estante.</p>
                </div>
              </div>
              <div class="col-md-6 col-xl-3">
                <div class="card-suave">
                  <div class="icone-suave"><i class="bi bi-person-badge"></i></div>
                  <h3>Autores e categorias</h3>
                  <p>Quem escreveu e em qual assunto o livro se encaixa.</p>
                </div>
              </div>
              <div class="col-md-6 col-xl-3">
                <div class="card-suave">
                  <div class="icone-suave"><i class="bi bi-people"></i></div>
                  <h3>Usuários</h3>
                  <p>Quem pode retirar e reservar do acervo.</p>
                </div>
              </div>
            </div>
          </section>

          <!-- COMO FUNCIONA -->
          <section class="secao">
            <h2>Como funciona</h2>
            <p class="mb-4">Três passos entre a estante e a sua casa.</p>
            <div class="row g-3">
              <div class="col-md-4">
                <div class="passo">
                  <div class="num">1</div>
                  <h3>Procure</h3>
                  <p>Navegue pelo catálogo e veja os títulos disponíveis.</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="passo">
                  <div class="num">2</div>
                  <h3>Reserve</h3>
                  <p>Registre a reserva informando o livro e a data.</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="passo">
                  <div class="num">3</div>
                  <h3>Retire</h3>
                  <p>Busque o exemplar e acompanhe a reserva pelo sistema.</p>
                </div>
              </div>
            </div>
          </section>

          <!-- IMAGEM DE FECHAMENTO -->
          <section class="secao">
            <div class="foto">
              <i class="bi bi-image"></i>
            
            
              <img src="../../config/foto3.jpg">
           
            </div>
          </section>

          <div class="rodape">
            Sistema de locadora · INF 4 · 2026
          </div>

        </main>
      </div>
    </div>
    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>
  </body>
</html>