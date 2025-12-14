<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';

$conexion = conectar();

if (empty($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    $_SESSION['mensaje_error'] = "No tienes permisos para crear usuarios.";
    header("Location: perfil_usuario.php");
    exit;
}

$nombre = $_POST['nombre'] ?? '';
$apellidos = $_POST['apellidos'] ?? '';
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
$nombre_usuario = $_POST['nombre_usuario'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$rol = $_POST['rol'] ?? 'usuario';

$hash = password_hash($password, PASSWORD_DEFAULT);

// Avatar opcional
$avatar = null;
if (!empty($_FILES['avatar']['name'])) {
    $ruta = "uploads/" . basename($_FILES['avatar']['name']);
    move_uploaded_file($_FILES['avatar']['tmp_name'], __DIR__ . "/../public/" . $ruta);
    $avatar = $ruta;
}

$stmt = $conexion->prepare("INSERT INTO usuarios (nombre, apellidos, fecha_nacimiento, nombre_usuario, email, password, avatar, rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$ok = $stmt->execute([$nombre, $apellidos, $fecha_nacimiento, $nombre_usuario, $email, $hash, $avatar, $rol]);

if ($ok) {
    $_SESSION['mensaje_exito'] = "Usuario creado correctamente.";
} else {
    $_SESSION['mensaje_error'] = "Error al crear el usuario.";
}

header("Location: perfil_usuario.php");
exit;
