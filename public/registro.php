<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
    $pais = $_POST['pais'] ?? '';
    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $errores = [];

    // Validaciones
    if (empty($nombre)) $errores['nombre'] = "El nombre es obligatorio.";
    if (empty($apellidos)) $errores['apellidos'] = "Los apellidos son obligatorios.";
    if (empty($fecha_nacimiento)) $errores['fecha_nacimiento'] = "La fecha de nacimiento es obligatoria.";
    if (empty($pais)) $errores['pais'] = "El país es obligatorio.";
    if (empty($nombre_usuario)) $errores['nombre_usuario'] = "El nombre de usuario es obligatorio.";
    if (empty($email)) {
        $errores['email'] = "El email es obligatorio.";
    } elseif (!validarEmail($email)) {
        $errores['email'] = "El email no es válido.";
    }
    if (empty($password)) {
        $errores['password'] = "La contraseña es obligatoria.";
    } elseif (strlen($password) < 8) {
        $errores['password'] = "La contraseña debe tener al menos 8 caracteres.";
    }

    if (empty($errores)) {
        try {
            $conexion = conectar();

            // Insertar usuario
            $sql = "INSERT INTO usuarios 
                    (nombre, apellidos, fecha_nacimiento, pais, nombre_usuario, email, password, avatar, rol)
                    VALUES (:nombre, :apellidos, :fecha_nacimiento, :pais, :nombre_usuario, :email, :password, :avatar, :rol)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':apellidos' => $apellidos,
                ':fecha_nacimiento' => $fecha_nacimiento,
                ':pais' => $pais,
                ':nombre_usuario' => $nombre_usuario,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':avatar' => 'default.png',
                ':rol' => 'user'
            ]);

            $nuevoUsuarioId = $conexion->lastInsertId();

            // Inicializar sesión del usuario
            $_SESSION['usuario'] = [
                'id' => $nuevoUsuarioId,
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                'fecha_nacimiento' => $fecha_nacimiento,
                'pais' => $pais,
                'nombre_usuario' => $nombre_usuario,
                'avatar' => "img/avatar/default.png",
                'email' => $email,
                'rol' => 'user'
            ];

            $_SESSION['mensaje_exito'] = "Bienvenido, {$nombre_usuario}!";

            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $errores['general'] = "Error al registrar el usuario.";
            error_log("Error de PDO: " . $e->getMessage());
        }
    }

    // Guardar errores y valores previos
    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['valores'] = $_POST;
        header("Location: registro_form.php");
        exit();
    }
}
