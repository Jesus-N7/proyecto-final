<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';

$conexion = conectar();

// Obtener ID
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Verificar sesión
if (empty($_SESSION['usuario'])) {
    $_SESSION['mensaje_error'] = "Debes iniciar sesión.";
    header("Location: login.php");
    exit;
}

// Evitar que un admin se borre a sí mismo
if ($_SESSION['usuario']['id'] == $id) {
    $_SESSION['mensaje_error'] = "No puedes borrarte a ti mismo.";
    header("Location: perfil_usuario.php");
    exit;
}

if ($id <= 0) {
    $_SESSION['mensaje_error'] = "Usuario no especificado.";
    header("Location: perfil_usuario.php");
    exit;
}

// Permisos: solo admin puede borrar
if ($_SESSION['usuario']['rol'] !== 'admin') {
    $_SESSION['mensaje_error'] = "No tienes permisos para borrar usuarios.";
    header("Location: perfil_usuario.php");
    exit;
}

// Ejecutar eliminación
$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
$ok = $stmt->execute([$id]);

if ($ok) {
    $_SESSION['mensaje_exito'] = "Usuario borrado correctamente.";
} else {
    $_SESSION['mensaje_error'] = "Error al borrar el usuario.";
}

header("Location: perfil_usuario.php");
exit;
