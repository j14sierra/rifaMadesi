<?php
$date = new DateTime();
$currentYear = $date->format('Y');

include_once("auth.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Rifa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* ocupa toda la ventana */
        }
        main {
            flex: 1; /* el main crece y empuja el footer abajo */
        }
    </style>
</head>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-dark text-light border-top border-warning shadow-sm">
        <div class="container text-center">
            <span class="fw-bold">
                &copy; <?= $currentYear ?> <span class="text-warning">Sistema de Rifa</span>.
                Todos los derechos reservados <br>
                <small>Powered by: <span class="text-light">Johan Camilo Sierra</span></small>
            </span>
        </div>
    </footer>

    <script src="script.js"></script>

</html>
