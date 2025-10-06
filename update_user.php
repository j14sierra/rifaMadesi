<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
include_once("db-connect.php");
include_once("auth.php");
// Solo si hay sesión
if(!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

if(isset($_POST['username'], $_POST['password'])) {
    $userId = $_SESSION['user_id'];
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET username='$username', password='$password' WHERE id=$userId";

    if($conn->query($sql)) {
        $_SESSION['username'] = $username; // actualizar sesión
        echo "ok";
    } else {
        http_response_code(500);
        echo "Error al actualizar: ".$conn->error;
    }
} else {
    http_response_code(400);
    echo "Datos incompletos.";
}
$conn->close();
