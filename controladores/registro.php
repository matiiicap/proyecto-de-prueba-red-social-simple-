<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $pass      = $_POST['password'] ?? '';
    $pass_conf = $_POST['password_confirm'] ?? '';
    $errores   = [];

    // Validaciones servidor
    if (empty($nombre))  $errores[] = "El nombre es obligatorio.";
    if (empty($email))   $errores[] = "El email es obligatorio.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "El email no es válido.";
    if (empty($pass))    $errores[] = "La contraseña es obligatoria.";
    if (strlen($pass) < 8) $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    if ($pass !== $pass_conf) $errores[] = "Las contraseñas no coinciden.";

    // Manejo de imagen
    $imagen_nombre = null;
    if (!empty($_FILES['imagen']['name'])) {
        $ext_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $ext_permitidas)) {
            $errores[] = "Solo se permiten imágenes (jpg, jpeg, png, gif, webp).";
        } else {
            $imagen_nombre = uniqid('img_') . '.' . $ext;
        }
    }

    if (!empty($errores)) {
        $_SESSION['errores_registro'] = $errores;
        $_SESSION['form_data'] = ['nombre' => $nombre, 'email' => $email];
        header("Location: ../vistas/registro.php");
        exit;
    }

    $conn = conectar();

    // Verificar email duplicado
    $stmt = $conn->prepare("SELECT id FROM usuario WHERE usr_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['errores_registro'] = ["Ese email ya está registrado."];
        $_SESSION['form_data'] = ['nombre' => $nombre, 'email' => $email];
        header("Location: ../vistas/registro.php");
        exit;
    }
    $stmt->close();

    // Guardar imagen
    if ($imagen_nombre) {
        $destino = __DIR__ . '/../uploads/' . $imagen_nombre;
        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            $_SESSION['errores_registro'] = ["Error al subir la imagen."];
            header("Location: ../vistas/registro.php");
            exit;
        }
    }

    // Insertar usuario
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO usuario (usr_name, usr_email, usr_pass, imagen) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $hash, $imagen_nombre);

    if ($stmt->execute()) {
        $_SESSION['exito_registro'] = "¡Cuenta creada con éxito! Ya podés iniciar sesión.";
        header("Location: ../vistas/login.php");
    } else {
        $_SESSION['errores_registro'] = ["Error al registrar: " . $conn->error];
        header("Location: ../vistas/registro.php");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../vistas/registro.php");
}
?>
