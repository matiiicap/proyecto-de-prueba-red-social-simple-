<?php
session_start();
$errores   = $_SESSION['errores_registro'] ?? [];
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['errores_registro'], $_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro — RedSocial</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<nav class="navbar">
    <a href="login.php" class="logo">🌿 RedSocial</a>
</nav>

<div class="container-sm">
    <div class="card">
        <h2>Crear cuenta</h2>

        <?php if (!empty($errores)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errores as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="../controladores/registro.php" method="POST" enctype="multipart/form-data" id="form-registro" novalidate>

            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre"
                    value="<?= htmlspecialchars($form_data['nombre'] ?? '') ?>"
                    placeholder="Tu nombre">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="<?= htmlspecialchars($form_data['email'] ?? '') ?>"
                    placeholder="correo@ejemplo.com">
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password"
                    placeholder="Mínimo 8 caracteres">
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmar contraseña</label>
                <input type="password" id="password_confirm" name="password_confirm"
                    placeholder="Repetí la contraseña">
            </div>

            <div class="form-group">
                <label for="imagen">Foto de perfil (opcional)</label>
                <input type="file" id="imagen" name="imagen" accept="image/*">
                <img id="preview-img" src="" alt="Preview">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Registrarme</button>
        </form>

        <div class="auth-link">
            ¿Ya tenés cuenta? <a href="login.php">Iniciá sesión</a>
        </div>
    </div>
</div>

<script>
// Preview de imagen
document.getElementById('imagen').addEventListener('change', function() {
    const file = this.files[0];
    const preview = document.getElementById('preview-img');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
});

// Validación cliente
document.getElementById('form-registro').addEventListener('submit', function(e) {
    const nombre  = document.getElementById('nombre').value.trim();
    const email   = document.getElementById('email').value.trim();
    const pass    = document.getElementById('password').value;
    const passConf = document.getElementById('password_confirm').value;
    const errores = [];

    if (!nombre)  errores.push("El nombre es obligatorio.");
    if (!email)   errores.push("El email es obligatorio.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errores.push("El email no es válido.");
    if (!pass)    errores.push("La contraseña es obligatoria.");
    if (pass.length < 8) errores.push("La contraseña debe tener al menos 8 caracteres.");
    if (pass !== passConf) errores.push("Las contraseñas no coinciden.");

    if (errores.length > 0) {
        e.preventDefault();
        // Mostrar errores en pantalla
        let alertDiv = document.querySelector('.alert');
        if (!alertDiv) {
            alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-error';
            document.querySelector('form').before(alertDiv);
        }
        alertDiv.innerHTML = '<ul>' + errores.map(e => `<li>${e}</li>`).join('') + '</ul>';
        alertDiv.scrollIntoView({ behavior: 'smooth' });
    }
});
</script>

</body>
</html>
