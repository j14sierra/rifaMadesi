<?php
session_start();
include_once("db-connect.php");

$conn->set_charset("utf8mb4");

// Si el usuario estaba logueado con "Recordarme", eliminamos el token en la BD
if (isset($_COOKIE['remember_token'])) {
    $token = $conn->real_escape_string($_COOKIE['remember_token']);

    // Buscar usuario por token y eliminarlo
    $qry = $conn->query("SELECT id FROM users WHERE remember_token = '$token' LIMIT 1");
    if ($qry && $qry->num_rows === 1) {
        $user = $qry->fetch_assoc();
        $conn->query("UPDATE users SET remember_token = NULL WHERE id = " . (int)$user['id']);
    }

    // Borrar cookie del token
    setcookie("remember_token", "", time() - 3600, "/", "", true, true);
}

// Borrar variables de sesión
session_unset();
session_destroy();

// Borrar cookies normales
setcookie("user_id", "", time() - 3600, "/", "", true, true);
setcookie("username", "", time() - 3600, "/", "", true, true);

header("Location: /rifa/login");
exit;
?>
