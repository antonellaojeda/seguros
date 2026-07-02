<?php
// Obtenemos los datos enviados desde login.php
$nombre = $_GET['nombre'] ?? 'Usuario';
$tipo_seguro = $_GET['tipo'] ?? 'No especificado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <main class="login-container">

        <h1>¡Bienvenido, <?php echo htmlspecialchars($nombre); ?>!</h1>

        <p style="font-size:16px; margin-top:15px;">
            Gracias por iniciar sesión. Aquí tienes tu información:
        </p>

        <div style="
            background:#ffffff;
            border:1px solid #dbe1f1;
            padding:15px;
            border-radius:10px;
            margin-top:20px;
            font-size:15px;
        ">
            <strong>Tipo de seguro contratado:</strong><br>
            <?php echo htmlspecialchars($tipo_seguro); ?>
        </div>

        <div style="margin-top:20px;">
            <a class="btn primary" href="index.html">Volver al inicio</a>
        </div>

    </main>
</body>
</html>
