<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $errores = [];

    if (empty($email))  $errores[] = "El email es obligatorio.";
    if (empty($pass))   $errores[] = "La contraseña es obligatoria.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "El email no es válido.";

    if (!empty($errores)) {
        $_SESSION['errores_login'] = $errores;
        header("Location: ../vistas/login.php");
        exit;
    }

    $conn = conectar();
    $stmt = $conn->prepare("SELECT id, usr_name, usr_email, usr_pass, imagen FROM usuario WHERE usr_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($pass, $usuario['usr_pass'])) {
            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['usr_name'];
            $_SESSION['usuario_email'] = $usuario['usr_email'];
            $_SESSION['usuario_imagen'] = $usuario['imagen'];
            header("Location: ../vistas/perfil.php");
            exit;
        } else {
            $_SESSION['errores_login'] = ["Contraseña incorrecta."];
        }
    } else {
        $_SESSION['errores_login'] = ["No existe una cuenta con ese email."];
    }

    $stmt->close();
    $conn->close();
    header("Location: ../vistas/login.php");
} else {
    header("Location: ../vistas/login.php");
}
?>
