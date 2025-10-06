<?php 
session_start();
include_once('header.php'); 
include_once("auth.php");
// Lista de páginas permitidas
$allowed_pages = ['draw','tickets','winners','dashboard','logout'];

// Página solicitada
$page = isset($_GET['page']) ? $_GET['page'] : "draw";

// Páginas protegidas por login
$protected_pages = ['draw','tickets','winners','dashboard'];


if(!in_array($page, $allowed_pages)) {
    $page = 'draw'; // fallback
}

// Verificar sesión si la página es protegida
if(in_array($page, $protected_pages) && !isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit;
}

// Incluir la página
include("{$page}.php"); 

include_once('footer.php'); 
?>
