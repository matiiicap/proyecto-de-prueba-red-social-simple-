<?php
session_start();
require_once '../config.php';

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Ver perfil propio o de otro usuario
$ver_id = isset($_GET['id']) ? (int)$_GET['id'] : $_SESSION['usuario_id'];
$es_propio = ($ver_id === $_SESSION['usuario_id']);

$conn = conectar();

// Datos del usuario a visualizar
$stmt = $conn->prepare("SELECT id, usr_name, usr_email, imagen FROM usuario WHERE id = ?");
$stmt->bind_param("i", $ver_id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario) {
    echo "Usuario no encontrado."; exit;
}

// Lista de todos los usuarios (menos el actual)
$todos = $conn->query("SELECT id, usr_name, usr_email, imagen FROM usuario ORDER BY usr_name ASC");

// Publicaciones del usuario visualizado
$stmt2 = $conn->prepare("SELECT mensaje, fecha FROM publicacion WHERE usuario_id = ? ORDER BY fecha DESC");
$stmt2->bind_param("i", $ver_id);
$stmt2->execute();
$publicaciones = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();

$exito_pub  = $_SESSION['exito_publicacion'] ?? '';
$error_pub  = $_SESSION['error_publicacion'] ?? '';
unset($_SESSION['exito_publicacion'], $_SESSION['error_publicacion']);

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($usuario['usr_name']) ?> — RedSocial</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<nav class="navbar">
    <a href="perfil.php" class="logo">🌿 RedSocial</a>
    <div class="nav-right">
        <span class="nav-user">Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></span>
        <a href="../controladores/logout.php" class="btn-logout">Cerrar sesión</a>
    </div>
</nav>

<div class="container">
    <div class="grid-2">

        <!-- COLUMNA IZQUIERDA: Perfil + Publicar -->
        <div>
            <!-- Datos del perfil -->
            <div class="card" style="margin-bottom: 20px;">
                <h2><?= $es_propio ? 'Mi perfil' : 'Perfil de usuario' ?></h2>
                <div class="perfil-header">
                    <?php if ($usuario['imagen']): ?>
                        <img src="../uploads/<?= htmlspecialchars($usuario['imagen']) ?>"
                             alt="Foto" class="perfil-avatar">
                    <?php else: ?>
                        <div class="perfil-avatar-placeholder">
                            <?= strtoupper(substr($usuario['usr_name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div class="perfil-info">
                        <h3><?= htmlspecialchars($usuario['usr_name']) ?></h3>
                        <p><?= htmlspecialchars($usuario['usr_email']) ?></p>
                        <?php if (!$es_propio): ?>
                            <a href="perfil.php" class="btn btn-sm btn-secondary" style="margin-top:8px; display:inline-block;">
                                ← Volver a mi perfil
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Formulario de publicación (solo perfil propio) -->
            <?php if ($es_propio): ?>
            <div class="card" style="margin-bottom: 20px;">
                <h2>Nueva publicación</h2>

                <?php if ($exito_pub): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($exito_pub) ?></div>
                <?php endif; ?>
                <?php if ($error_pub): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error_pub) ?></div>
                <?php endif; ?>

                <form action="../controladores/publicar.php" method="POST" id="form-pub">
                    <div class="form-group">
                        <label for="mensaje">¿Qué estás pensando?</label>
                        <textarea id="mensaje" name="mensaje" placeholder="Escribí algo..." maxlength="500"></textarea>
                        <div class="char-count" id="char-count">0 / 500</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Publicar</button>
                </form>
            </div>
            <?php endif; ?>

            <!-- Publicaciones -->
            <div class="card">
                <h2>
                    <?= $es_propio ? 'Mis publicaciones' : 'Publicaciones' ?>
                </h2>
                <?php if (empty($publicaciones)): ?>
                    <p style="color: var(--muted); font-size: 0.9rem;">
                        <?= $es_propio ? 'Todavía no publicaste nada.' : 'Este usuario no tiene publicaciones.' ?>
                    </p>
                <?php else: ?>
                    <?php foreach ($publicaciones as $pub): ?>
                        <div class="publicacion">
                            <p><?= nl2br(htmlspecialchars($pub['mensaje'])) ?></p>
                            <div class="pub-fecha">
                                <?= date('d/m/Y H:i', strtotime($pub['fecha'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- COLUMNA DERECHA: Lista de usuarios -->
        <div>
            <div class="card">
                <h2>Usuarios registrados</h2>
                <?php if ($todos->num_rows === 0): ?>
                    <p style="color:var(--muted); font-size:0.9rem;">No hay otros usuarios.</p>
                <?php else: ?>
                    <?php while ($u = $todos->fetch_assoc()): ?>
                        <a href="perfil.php?id=<?= $u['id'] ?>" class="usuario-item">
                            <div class="mini-avatar">
                                <?php if ($u['imagen']): ?>
                                    <img src="../uploads/<?= htmlspecialchars($u['imagen']) ?>" alt="">
                                <?php else: ?>
                                    <?= strtoupper(substr($u['usr_name'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                            <div class="info">
                                <strong><?= htmlspecialchars($u['usr_name']) ?></strong>
                                <?php if ($u['id'] === $_SESSION['usuario_id']): ?>
                                    <span> (vos)</span>
                                <?php endif; ?>
                                <br>
                                <span><?= htmlspecialchars($u['usr_email']) ?></span>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
// Contador de caracteres para publicación
const textarea = document.getElementById('mensaje');
const counter  = document.getElementById('char-count');

if (textarea) {
    textarea.addEventListener('input', function() {
        const len = this.value.length;
        counter.textContent = len + ' / 500';
        counter.className = 'char-count' + (len > 450 ? ' warning' : '');
    });

    // Validación cliente
    document.getElementById('form-pub').addEventListener('submit', function(e) {
        if (!textarea.value.trim()) {
            e.preventDefault();
            let alertDiv = document.querySelector('.alert');
            if (!alertDiv) {
                alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-error';
                document.querySelector('form').before(alertDiv);
            }
            alertDiv.textContent = 'El mensaje no puede estar vacío.';
        }
    });
}
</script>

</body>
</html>
