<?php
session_start();
include_once("db-connect.php");

$conn->set_charset("utf8mb4");

// Si ya está logueado, redirige al inicio
if (isset($_SESSION['user_id'])) {
    header("Location: /rifa");
    exit();
}

$error = "";

// Verificar si hay cookie de token (recordarme)
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $conn->real_escape_string($_COOKIE['remember_token']);
    $qry = $conn->query("SELECT id, username FROM users WHERE remember_token='$token' LIMIT 1");

    if ($qry && $qry->num_rows === 1) {
        $user = $qry->fetch_assoc();
        // Restaurar sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: /rifa");
        exit();
    }
}

// Prellenar el nombre de usuario si existe cookie
$last_username = isset($_COOKIE['last_username']) ? htmlspecialchars($_COOKIE['last_username']) : '';

// Marcar el checkbox automáticamente si hay token o cookie remember_checked
$remember_checked = (isset($_COOKIE['remember_token']) && !empty($_COOKIE['remember_token']))
    || (isset($_COOKIE['remember_checked']) && $_COOKIE['remember_checked'] === '1');

// PROCESAR LOGIN
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($conn->real_escape_string($_POST['username']));
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $qry = $conn->query("SELECT * FROM users WHERE username='$username' LIMIT 1");

    if ($qry && $qry->num_rows === 1) {
        $user = $qry->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Iniciar sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Guardar último usuario usado (solo nombre)
            setcookie("last_username", $user['username'], time() + 30 * 24 * 60 * 60, "/", "", false, true);

            if ($remember) {
                // Generar token seguro
                $token = bin2hex(random_bytes(32));
                $conn->query("UPDATE users SET remember_token='$token' WHERE id=" . (int)$user['id']);

                // Cookies seguras
                setcookie("remember_token", $token, time() + 30 * 24 * 60 * 60, "/", "", false, true);
                setcookie("remember_checked", "1", time() + 30 * 24 * 60 * 60, "/", "", false, true);
            } else {
                // Limpiar token si desmarca el checkbox
                $conn->query("UPDATE users SET remember_token=NULL WHERE id=" . (int)$user['id']);
                setcookie("remember_token", "", time() - 3600, "/", "", false, true);
                setcookie("remember_checked", "", time() - 3600, "/", "", false, true);
            }

            header("Location: /rifa");
            exit;
        } else {
            $error = "Usuario o contraseña incorrecta.";
        }
    } else {
        $error = "Usuario o contraseña incorrecta.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login - Sorteo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #050505;
            color: white;
        }

        .login-card {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: #212529;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .form-control {
            background: #333;
            border: none;
            color: #fff;
        }

        .form-control:focus {
            background: #444;
            color: #fff;
            box-shadow: none;
        }

        .btn-warning {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h3 class="text-center mb-4">Iniciar Sesión</h3>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['expired'])): ?>
            <div class="alert alert-warning">
                Tu sesión ha expirado por inactividad. Por favor, vuelve a iniciar sesión.
            </div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Usuario</label>
                <input type="text" name="username" id="username" class="form-control" required value="<?= $last_username ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input" <?= $remember_checked ? 'checked' : '' ?>>
                <label class="form-check-label" for="remember">Recordarme</label>
            </div>
            <button type="submit" class="btn btn-warning w-100">Entrar</button>
        </form>
    </div>
</body>

</html>