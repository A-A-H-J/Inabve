<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/login.css">
    <title>INABVE — Iniciar sesión</title>
</head>
<body>

<div class="login-container">
    <form id="formLogin" class="login-form" action="index.php?action=login" method="POST" novalidate>

        <div class="login-header">
            <div class="login-logo-text">INABVE</div>
            <div class="login-subtitle">Colegio Español Padre Arrupe</div>
        </div>

        <div class="login-divider">Acceso al sistema</div>

        <div class="field">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="name" class="login-input" placeholder="Tu nombre de usuario" autocomplete="username">
        </div>

        <div class="field">
            <label for="contra">Contraseña</label>
            <input type="password" id="contra" name="password" class="login-input" placeholder="••••••••" autocomplete="current-password">
        </div>

        <p id="mensajeError" class="login-error"><?php echo htmlspecialchars($error ?? ''); ?></p>

        <button type="submit" class="login-button">Entrar</button>

        <p class="login-footer">Sistema de gestión de materiales educativos</p>
    </form>
</div>

<script src="public/js/loginJS.js"></script>
</body>
</html>