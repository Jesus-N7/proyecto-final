<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $conexion = conectar();

    // Validación de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['errores_recuperar']['email'] = "Formato de correo inválido";
        header("Location: index.php");
        exit;
    }

    // Comprobar si existe en la BD
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Guardar email para el formulario
        $_SESSION['valores_nueva'] = ['email' => $email];

        // Abrir el modal
        $_SESSION['modalOpen'] = 'nueva';

        $_SESSION['mensaje_exito'] = "Introduce tu nueva contraseña.";

        header("Location: index.php");
        exit;
    } else {
        $_SESSION['errores_recuperar']['general'] = "El correo no está registrado.";
        header("Location: index.php");
        exit;
    }
}
