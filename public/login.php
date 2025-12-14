<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger y sanitizar datos
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    // Guardar valores previos
    $_SESSION['valores_login'] = ['email' => $email];

    // Validaciones
    if (empty($email)) {
        $errores['email'] = "El email es obligatorio.";
    } elseif (!validarEmail($email)) {
        $errores['email'] = "El email no es válido.";
    }

    if (empty($password)) {
        $errores['password'] = "La contraseña es obligatoria.";
    }

    if (empty($errores)) {
        try {
            $conexion = conectar();
            $sql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($password, $usuario['password'])) {
                session_regenerate_id(true);

                // Guardar datos del usuario
                $_SESSION['usuario'] = [
                    'id' => $usuario['id'],
                    'nombre' => $usuario['nombre'] ?? '',
                    'apellidos' => $usuario['apellidos'] ?? '',
                    'fecha_nacimiento' => $usuario['fecha_nacimiento'] ?? '',
                    'pais' => $usuario['pais'] ?? '',
                    'nombre_usuario' => $usuario['nombre_usuario'] ?? '',
                    'avatar' => !empty($usuario['avatar'])
                        ? $usuario['avatar']
                        : "img/avatar/default.png",
                    'email' => $usuario['email'] ?? '',
                    'rol' => $usuario['rol'] ?? 'user'
                ];


                // Mensaje de bienvenida
                $_SESSION['mensaje_exito'] = "Bienvenido, {$usuario['nombre_usuario']}!";

                // Limpiar valores previos
                unset($_SESSION['valores_login'], $_SESSION['errores_login']);

                header("Location: index.php");
                exit();
            } else {
                $errores['general'] = "Credenciales incorrectas.";
            }
        } catch (PDOException $e) {
            $errores['general'] = "Error al procesar la solicitud.";
            error_log("Error de PDO: " . $e->getMessage());
        }
    }

    // Guardar errores y redirigir
    if (!empty($errores)) {
        $_SESSION['errores_login'] = $errores;
        header("Location: index.php#loginModal");
        exit();
    }
}
