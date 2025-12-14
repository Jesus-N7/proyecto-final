<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

session_start();
$conexion = conectar();

// Obtener ID del usuario a editar
$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['mensaje_error'] = "Usuario no especificado.";
    header("Location: perfil_usuario.php?tab=usuarios");
    exit;
}

// Comprobar permisos
if ($_SESSION['usuario']['rol'] !== 'admin' && $id != $_SESSION['usuario']['id']) {
    $_SESSION['mensaje_error'] = "No tienes permisos para editar este usuario.";
    header("Location: perfil_usuario.php?tab=usuarios");
    exit;
}

// Obtener datos del usuario
$stmt = $conexion->prepare("SELECT nombre, apellidos, fecha_nacimiento, nombre_usuario, email, avatar, rol FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    $_SESSION['mensaje_error'] = "Usuario no encontrado.";
    header("Location: perfil_usuario.php?tab=usuarios");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Variables
    $nombre = $_POST['nombre'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $fecha_nacimiento  = $_POST['fecha_nacimiento'] ?? '';
    $nombre_usuario = $_POST['nombre_usuario'] ?? '';
    $email = $_POST['email'] ?? '';
    $rol = $_POST['rol'] ?? $usuario['rol']; // solo admin puede cambiar rol

    $errores = [];

    // Validaciones
    $errores = validarCamposRequeridos([
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'fecha_nacimiento' => $fecha_nacimiento,
        'nombre_usuario' => $nombre_usuario,
        'email' => $email
    ], $errores);

    if (!validarEmail($email)) {
        $errores['email'] = "El email no es válido.";
    }

    if (!validarFechaNacimiento($fecha_nacimiento)) {
        $errores['fecha_nacimiento'] = "La fecha de nacimiento no es válida.";
    }

    // Email duplicado
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = :email AND id != :id");
    $stmt->execute(['email' => $email, 'id' => $id]);
    if ($stmt->fetch()) $errores['email'] = "El email ya está registrado por otro usuario.";

    // Nombre usuario duplicado
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE nombre_usuario = :nick AND id != :id");
    $stmt->execute(['nick' => $nombre_usuario, 'id' => $id]);
    if ($stmt->fetch()) $errores['nombre_usuario'] = "El nombre de usuario ya está en uso.";

    if (!empty($errores)) {
        $_SESSION['mensaje_error'] = implode("<br>", $errores);
        header("Location: admin_editar_usuario.php?id=$id");
        exit;
    }

    // Avatar
    $avatarActual = $usuario['avatar'] ?? "img/avatar/default.png";
    $avatarNuevo  = $avatarActual;

    if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $dir = __DIR__ . "/img/avatar/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $nombreArchivo = time() . "_" . basename($_FILES['avatar']['name']);
        $rutaDestino = $dir . $nombreArchivo;
        $rutaRelativa = "img/avatar/" . $nombreArchivo;

        if (!validarImagen($nombreArchivo)) {
            $_SESSION['mensaje_error'] = "Formato de imagen no válido.";
            header("Location: admin_editar_usuario.php?id=$id");
            exit;
        }

        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $rutaDestino)) {
            $_SESSION['mensaje_error'] = "Error al guardar la imagen.";
            header("Location: admin_editar_usuario.php?id=$id");
            exit;
        }

        if ($avatarActual !== "img/avatar/default.png") {
            $rutaAnterior = __DIR__ . "/" . $avatarActual;
            if (file_exists($rutaAnterior)) unlink($rutaAnterior);
        }

        $avatarNuevo = $rutaRelativa;
    }

    // Actualizar BD
    $sql = "UPDATE usuarios 
            SET nombre = :nombre, apellidos = :apellidos, fecha_nacimiento = :fecha_nacimiento,
                nombre_usuario = :nombre_usuario, avatar = :avatar, email = :email, rol = :rol
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);
    $ok = $stmt->execute([
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'fecha_nacimiento' => $fecha_nacimiento,
        'nombre_usuario' => $nombre_usuario,
        'avatar' => $avatarNuevo,
        'email' => $email,
        'rol' => $rol,
        'id' => $id
    ]);

    if (!$ok) {
        $_SESSION['mensaje_error'] = "Error al actualizar los datos.";
        header("Location: admin_editar_usuario.php?id=$id");
        exit;
    }

    // Actualizar sesión
    if ($id == $_SESSION['usuario']['id']) {
        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['apellidos'] = $apellidos;
        $_SESSION['usuario']['fecha_nacimiento'] = $fecha_nacimiento;
        $_SESSION['usuario']['nombre_usuario'] = $nombre_usuario;
        $_SESSION['usuario']['avatar'] = $avatarNuevo;
        $_SESSION['usuario']['email'] = $email;
        $_SESSION['usuario']['rol'] = $rol;
    }

    $_SESSION['mensaje_exito'] = "Usuario actualizado correctamente.";
    header("Location: perfil_usuario.php?tab=usuarios");
    exit;
}
