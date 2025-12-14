<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

$conexion = conectar();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_SESSION['usuario']['id'];

    // Variables
    $nombre = $_POST['nombre'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $fecha_nacimiento  = $_POST['fecha_nacimiento'] ?? '';
    $nombre_usuario = $_POST['nombre_usuario'] ?? '';
    $email = $_POST['email'] ?? '';

    $errores = [];

    // Campos requeridos
    $errores = validarCamposRequeridos([
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'fecha_nacimiento' => $fecha_nacimiento,
        'nombre_usuario' => $nombre_usuario,
        'email' => $email
    ], $errores);

    // Email
    if (!validarEmail($email)) {
        $errores['email'] = "El email no es válido.";
    }

    // Fecha nacimiento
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

    // Si hay errores, volver al perfil
    if (!empty($errores)) {
        $_SESSION['mensaje_error'] = implode("<br>", $errores);
        header("Location: perfil_usuario.php?tab=perfil");
        exit;
    }

    // Avatar
    $avatarActual = $_SESSION['usuario']['avatar'] ?? "img/avatar/default.png";
    $avatarNuevo  = $avatarActual; // valor por defecto

    if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {

        $dir = __DIR__ . "/img/avatar/";

        // Crear carpeta si no existe
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $nombreArchivo = time() . "_" . basename($_FILES['avatar']['name']);
        $rutaDestino = $dir . $nombreArchivo;
        $rutaRelativa = "img/avatar/" . $nombreArchivo;

        // Validar extensión
        if (!validarImagen($nombreArchivo)) {
            $_SESSION['mensaje_error'] = "Formato de imagen no válido.";
            header("Location: perfil_usuario.php?tab=perfil");
            exit;
        }

        // Subir imagen
        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $rutaDestino)) {
            $_SESSION['mensaje_error'] = "Error al guardar la imagen.";
            header("Location: perfil_usuario.php?tab=perfil");
            exit;
        }

        // Borrar avatar anterior
        if ($avatarActual !== "img/avatar/default.png") {
            $rutaAnterior = __DIR__ . "/" . $avatarActual;
            if (file_exists($rutaAnterior)) unlink($rutaAnterior);
        }

        // Guardar nuevo
        $avatarNuevo = $rutaRelativa;
    }


    // Actualizar
    $sql = "UPDATE usuarios 
            SET nombre = :nombre, apellidos = :apellidos, fecha_nacimiento = :fecha_nacimiento,
                nombre_usuario = :nombre_usuario, avatar = :avatar, email = :email
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);
    $ok = $stmt->execute([
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'fecha_nacimiento' => $fecha_nacimiento,
        'nombre_usuario' => $nombre_usuario,
        'avatar' => $avatarNuevo,
        'email' => $email,
        'id' => $id
    ]);

    if (!$ok) {
        $_SESSION['mensaje_error'] = "Error al actualizar los datos.";
        header("Location: perfil_usuario.php?tab=perfil");
        exit;
    }

    // Actualizar sesión
    $_SESSION['usuario']['nombre'] = $nombre;
    $_SESSION['usuario']['apellidos'] = $apellidos;
    $_SESSION['usuario']['fecha_nacimiento'] = $fecha_nacimiento;
    $_SESSION['usuario']['nombre_usuario'] = $nombre_usuario;
    $_SESSION['usuario']['avatar'] = $avatarNuevo;
    $_SESSION['usuario']['email'] = $email;

    $_SESSION['mensaje_exito'] = "Datos actualizados correctamente, $nombre_usuario.";
    header("Location: perfil_usuario.php?tab=perfil");
    exit;
}
