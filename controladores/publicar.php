<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../vistas/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($mensaje)) {
        $_SESSION['error_publicacion'] = "El mensaje no puede estar vacío.";
        header("Location: ../vistas/perfil.php");
        exit;
    }

    if (strlen($mensaje) > 500) {
        $_SESSION['error_publicacion'] = "El mensaje no puede superar los 500 caracteres.";
        header("Location: ../vistas/perfil.php");
        exit;
    }

    $conn = conectar();
    $stmt = $conn->prepare("INSERT INTO publicacion (usuario_id, mensaje) VALUES (?, ?)");
    $stmt->bind_param("is", $_SESSION['usuario_id'], $mensaje);

    if ($stmt->execute()) {
        $_SESSION['exito_publicacion'] = "Publicación enviada.";
    } else {
        $_SESSION['error_publicacion'] = "Error al publicar.";
    }

    $stmt->close();
    $conn->close();
}

header("Location: ../vistas/perfil.php");
exit;
?>
