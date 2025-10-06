<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error 404 - Página no encontrada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #212529, #212529);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .error-container {
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }
        .error-code {
            font-size: 8rem;
            font-weight: bold;
            color: #ff4c4c;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        .error-message {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .btn-home {
            padding: 12px 30px;
            border-radius: 30px;
            font-size: 1.1rem;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <p class="error-message">Oops 😢 La página que buscas no existe.</p>
        <a href="/rifa/login" class="btn btn-light btn-home shadow">Volver al inicio</a>
    </div>
</body>
</html>
