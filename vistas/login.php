<?php
session_start();

// Si ya está logueado, redirigir al perfil
if (isset($_SESSION['usuario_id'])) {
    header("Location: perfil.php");
    exit;
}

$errores = $_SESSION['errores_login'] ?? [];
$exito   = $_SESSION['exito_registro'] ?? '';
unset($_SESSION['errores_login'], $_SESSION['exito_registro']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — RedSocial</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<nav class="navbar">
    <a href="login.php" class="logo"> RedSocial</a>
</nav>

<div class="container-sm">
    <div class="card">
        <h2>Iniciar sesión</h2>

        <?php if ($exito): ?>
        <div class="alert alert-success"><?= htmlspecialchars($exito) ?></div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errores as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="../controladores/login.php" method="POST" id="form-login" novalidate>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    placeholder="correo@ejemplo.com">
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password"
                    placeholder="Tu contraseña">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Entrar</button>
        </form>

        <div class="auth-link">
            ¿No tenés cuenta? <a href="registro.php">Registrate</a>
        </div>
    </div>
</div>

<script>
document.getElementById('form-login').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value.trim();
    const pass  = document.getElementById('password').value;
    const errores = [];

    if (!email)  errores.push("El email es obligatorio.");
    if (!pass)   errores.push("La contraseña es obligatoria.");
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errores.push("El email no es válido.");

    if (errores.length > 0) {
        e.preventDefault();
        let alertDiv = document.querySelector('.alert');
        if (!alertDiv) {
            alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-error';
            document.querySelector('form').before(alertDiv);
        }
        alertDiv.innerHTML = '<ul>' + errores.map(err => `<li>${err}</li>`).join('') + '</ul>';
    }
});
</script>

</body>
</html>
