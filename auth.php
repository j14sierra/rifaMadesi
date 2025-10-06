<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tiempo máximo de inactividad (en segundos)
$timeout = 5 * 60; // 5 minutos

// Si no hay sesión activa, redirigir al login
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}

// Comprobar inactividad
if (isset($_SESSION['last_activity'])) {
    $inactividad = time() - $_SESSION['last_activity'];

    if ($inactividad > $timeout) {
        session_unset();
        session_destroy();
        header("Location: /rifa/login?expired=1");
        exit();
    }
}

// Actualizar tiempo de última actividad
$_SESSION['last_activity'] = time();
?>

<!-- Script de inactividad en el cliente -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function() {
    const TIMEOUT = 1 * 60 * 1000; // 5 minutos en ms
    let timer;

    function resetTimer() {
        clearTimeout(timer);
        timer = setTimeout(showExpireAlert, TIMEOUT);
    }

    function showExpireAlert() {
        Swal.fire({
            icon: 'warning',
            title: 'Sesión expirada',
            text: 'Tu sesión ha expirado por inactividad. Por favor, inicia sesión nuevamente.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: 'Aceptar'
        }).then(() => {
            window.location.href = "/rifa/logout";
        });
    }

    window.onload = resetTimer;
    document.onmousemove = resetTimer;
    document.onkeypress = resetTimer;
    document.onscroll = resetTimer;
    document.onclick = resetTimer;
})();
</script>
