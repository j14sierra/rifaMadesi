<?php
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])) {
  $_SESSION['user_id'] = $_COOKIE['user_id'];
  $_SESSION['username'] = $_COOKIE['username'];
}

$username = $_SESSION['username'];
include_once("auth.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema Sorteos</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="https://aulavirtual.coopservivelez.com/pluginfile.php?file=%2F1%2Ftheme_academi%2Ffavicon%2F1732627566%2FLogo-coop.ico" type="image/x-icon" />

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body style="background:#085EAC;">

  <!-- NAVBAR solo móviles -->
  <nav class="navbar navbar-dark bg-dark d-md-none">
    <div class="container-fluid">
      <button class="btn btn-outline-warning" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile"
        aria-controls="sidebarMobile">
        ☰ Menú
      </button>
    </div>
  </nav>

  <!-- Sidebar fijo en PC -->
  <div id="sidebarDesktop" class="d-none d-md-flex flex-column flex-shrink-0 p-3 text-bg-dark"
    style="width: 260px; height: 100vh; position: fixed;">
    <h5 class="mb-4 text-light">Bienvenido <span class="text-warning"><?= htmlspecialchars($username) ?></span></h5>

    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'dashboard') ? "active text-warning fw-bold" : "text-light" ?>"
          href="./?page=dashboard">
          📊 Dashboard
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= (!isset($_GET['page']) || (isset($_GET['page']) && $_GET['page'] == 'draw')) ? "active text-warning fw-bold" : "text-light" ?>" href="./">
          🎲 Rifa
        </a>
      </li>
      <li>
        <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'tickets') ? "active text-warning fw-bold" : "text-light" ?>" href="./?page=tickets">
          👥 Jugadores
        </a>
      </li>
      <li>
        <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'winners') ? "active text-warning fw-bold" : "text-light" ?>" href="./?page=winners">
          🏆 Ganadores
        </a>
      </li>
    </ul>

    <hr class="text-secondary">

    <div class="d-flex flex-column gap-2">
      <button class="btn btn-warning btn-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#asociadoModal">
        🎁 Agregar
      </button>
      <button class="btn btn-warning btn-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#configModal">
        ⚙️ Configuración
      </button>
      <a href="/rifa/logout" class="btn btn-outline-light btn-sm fw-bold px-3">🚪 Cerrar sesión</a>
    </div>
  </div>

  <!-- Sidebar en móviles (offcanvas) -->
  <div class="offcanvas offcanvas-start d-md-none text-bg-dark" tabindex="-1" id="sidebarMobile"
    style="width: 260px;">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Bienvenido <span class="text-warning"><?= htmlspecialchars($username) ?></span></h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'dashboard') ? "active text-warning fw-bold" : "text-light" ?>"
            href="./?page=dashboard" data-bs-dismiss="offcanvas">
            📊 Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (!isset($_GET['page']) || (isset($_GET['page']) && $_GET['page'] == 'draw')) ? "active text-warning fw-bold" : "text-light" ?>" href="./" data-bs-dismiss="offcanvas">
            🎲 Rifa
          </a>
        </li>
        <li>
          <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'tickets') ? "active text-warning fw-bold" : "text-light" ?>" href="./?page=tickets" data-bs-dismiss="offcanvas">
            👥 Jugadores
          </a>
        </li>
        <li>
          <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'winners') ? "active text-warning fw-bold" : "text-light" ?>" href="./?page=winners" data-bs-dismiss="offcanvas">
            🏆 Ganadores
          </a>
        </li>
      </ul>

      <hr class="text-secondary">

      <div class="d-flex flex-column gap-2">
        <button class="btn btn-warning btn-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#asociadoModal">
          🎁 Agregar
        </button>
        <button class="btn btn-warning btn-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#configModal">
          ⚙️ Configuración
        </button>
        <a href="/rifa/logout" class="btn btn-outline-light btn-sm fw-bold px-3">🚪 Cerrar sesión</a>
      </div>
    </div>
  </div>

  <!-- Contenido principal -->
  <div id="content" class="p-4" style="margin-left: 260px;">
    <!-- Aquí va el resto de tus páginas -->