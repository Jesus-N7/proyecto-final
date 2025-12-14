<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

$email = mb_strtolower(trim($_POST['email'] ?? ''));
$password = trim($_POST['password'] ?? '');
$password2 = trim($_POST['password2'] ?? '');

$errores = [];

// Guardar valores previos
$_SESSION['valores_nueva'] = ['email' => $email];

// Validaciones
if (empty($password)) {
    $errores['password'] = "La contraseña es obligatoria.";
}
if (empty($password2)) {
    $errores['password2'] = "Debes repetir la contraseña.";
}
if (!empty($password) && !empty($password2) && $password !== $password2) {
    $errores['password2'] = "Las contraseñas no coinciden.";
}
if (!empty($password) && !longPassword($password)) {
    $errores['password'] = "La contraseña debe tener al menos 8 caracteres.";
}

if (empty($errores)) {
    try {
        $conexion = conectar();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password = :password WHERE email = :email";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':password' => $hashedPassword, ':email' => $email]);

        if ($stmt->rowCount() === 0) {
            $errores['general'] = "No se encontró ninguna cuenta asociada al email.";
        } else {
            $_SESSION['mensaje_exito'] = "Contraseña actualizada correctamente.";
            unset($_SESSION['valores_nueva'], $_SESSION['errores_nueva']);
            header("Location: index.php#loginModal");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Error de PDO: " . $e->getMessage());
        $errores['general'] = "Error al actualizar la contraseña.";
    }
}

// Guardar errores y redirigir al modal de nueva contraseña
if (!empty($errores)) {
    $_SESSION['errores_nueva'] = $errores;
    header("Location: index.php#nuevaPasswordModal");
    exit;
}
