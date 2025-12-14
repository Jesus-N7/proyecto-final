<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

if (isset($_SESSION['mensaje_exito'])) {
    $mensaje_exito = $_SESSION['mensaje_exito'];
    unset($_SESSION['mensaje_exito']);
}

if (isset($_SESSION['mensaje_error'])) {
    $mensaje_error = $_SESSION['mensaje_error'];
    unset($_SESSION['mensaje_error']);
}

// Decidir qué modal abrir
$modalOpen = '';
if (!empty($_SESSION['errores_login'])) {
    $modalOpen = 'login';
} elseif (!empty($_SESSION['errores_registro'])) {
    $modalOpen = 'registro';
} elseif (!empty($_SESSION['errores_recuperar'])) {
    $modalOpen = 'recuperar';
} elseif (!empty($_SESSION['errores_nueva'])) {
    $modalOpen = 'nueva';
} elseif (!empty($_SESSION['modalOpen'])) {
    $modalOpen = $_SESSION['modalOpen'];
    unset($_SESSION['modalOpen']);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelFear</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Cinzel:wght@400;700&family=VT323&family=Press+Start+2P&family=DotGothic16&family=Eater&family=Nosifer&family=Creepster&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/mensajes.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/contenido.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/registro.css">
    <link rel="stylesheet" href="css/recuperar_contraseña.css">
    <link rel="stylesheet" href="css/nueva_contraseña.css">
    <link rel="stylesheet" href="css/busquedas.css">
    <link rel="stylesheet" href="css/datos.css">
    <link rel="stylesheet" href="css/botones_fav_pen.css">
</head>

<body data-modal-open="<?= htmlspecialchars($modalOpen) ?>">

    <?php if (!empty($mensaje_exito)): ?>
        <div class="mensaje exito">
            <?= htmlspecialchars($mensaje_exito) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($mensaje_error)): ?>
        <div class="mensaje error">
            ❌ <?= htmlspecialchars($mensaje_error) ?>
        </div>
    <?php endif; ?>

    <?php include 'header.php'; ?>

    <main>
        <?php include 'contenido.php'; ?>
        <script>
            const usuarioLogeado = <?php echo isset($_SESSION['usuario']) ? 'true' : 'false'; ?>;
        </script>
    </main>

    <?php include 'footer.php'; ?>

    <!-- Scripts -->
    <script src="js/mensajes.js"></script>
    <script src="js/mostrar_puntuaciones.js"></script>
    <script src="js/mostrar_lanzamientos.js"></script>
    <script src="js/mostrar_buscados.js"></script>
    <script src="js/mostrar_datos.js"></script>
    <script src="js/modales.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const params = new URLSearchParams(window.location.search);
            const q = params.get("q");
            if (q) {
                obtenerJuegos(q).then(mostrarJuegosPortada);
            }
        });
    </script>

    <!-- Modal para iniciar sesión -->
    <div id="loginModal" class="modal oculto">
        <div class="modal-contenido">
            <?php include 'login_form.php'; ?>
            <button type="button" class="btn-sesion" onclick="cerrarLoginModal()">Cerrar</button>
        </div>
    </div>

    <!-- Modal para registrarte -->
    <div id="registroModal" class="modal oculto">
        <div class="modal-contenido">
            <?php include 'registro_form.php'; ?>
            <button type="button" class="btn-sesion" onclick="cerrarRegistroModal()">Cerrar</button>
        </div>
    </div>

    <!-- Modal para recuperar contraseña -->
    <div id="recuperarModal" class="modal oculto">
        <div class="modal-contenido">
            <?php include 'recuperar_password_form.php'; ?>
            <button type="button" class="btn-sesion" onclick="cerrarRecuperarModal()">Cerrar</button>
        </div>
    </div>

    <!-- Modal para nueva contraseña -->
    <div id="nuevaPasswordModal" class="modal oculto">
        <div class="modal-contenido">
            <?php include 'nueva_password_form.php'; ?>
            <button type="button" class="btn-sesion" onclick="cerrarNuevaPasswordModal()">Cerrar</button>
        </div>
    </div>

</body>

</html>