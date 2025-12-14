<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['mensaje_exito'])) {
    $mensaje_exito = $_SESSION['mensaje_exito'];
    unset($_SESSION['mensaje_exito']);
}

if (isset($_SESSION['mensaje_error'])) {
    $mensaje_error = $_SESSION['mensaje_error'];
    unset($_SESSION['mensaje_error']);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario - PixelFear</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Cinzel:wght@400;700&family=VT323&family=Press+Start+2P&family=DotGothic16&family=Eater&family=Nosifer&family=Creepster&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/mensajes.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/busquedas.css">
    <link rel="stylesheet" href="css/datos.css">
    <link rel="stylesheet" href="css/perfil_usuario.css">
    <link rel="stylesheet" href="css/listas_favs_pens.css">
    <link rel="stylesheet" href="css/perfil_datos.css">
    <link rel="stylesheet" href="css/modificar.css">
    <link rel="stylesheet" href="css/admin.css">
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

    <main class="perfil-contenido">
        <div class="tabs">
            <button class="tab-btn activo" data-tab="perfil">Perfil</button>
            <button class="tab-btn" data-tab="favoritos">Favoritos</button>
            <button class="tab-btn" data-tab="pendientes">Pendientes</button>
            <?php if (!empty($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
                <button class="tab-btn" data-tab="usuarios">Usuarios</button>
            <?php endif; ?>
        </div>

        <div class="tab-content" id="perfil">
            <?php include __DIR__ . "/perfil_datos.php"; ?>
        </div>

        <div class="tab-content oculto" id="favoritos">
            <div id="lista-favoritos"></div>
        </div>

        <div class="tab-content oculto" id="pendientes">
            <div id="lista-pendientes"></div>
        </div>

        <!-- Contenedor para resultados de búsqueda -->
        <section>
            <div class="lista-buscados"></div>
        </section>

        <!-- Contenedor gestión de usuarios -->
        <?php if (!empty($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
            <div class="tab-content oculto" id="usuarios">
                <?php include __DIR__ . "/admin_usuarios_panel.php"; ?>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>

    <!-- Modal para modificar perfil -->
    <div id="perfilModal" class="modal oculto">
        <div class="modal-contenido">
            <?php include 'modificar_datos_form.php'; ?>
        </div>
    </div>

    <!-- Modal para editar usuario -->
    <div id="editarUsuarioModal" class="modal oculto">
        <div class="modal-contenido"></div>
    </div>

    <!-- Modal de confirmación de eliminación -->
    <div id="borrarUsuarioModal" class="modal oculto">
        <div class="modal-contenido">
            <h2>Confirmar</h2>
            <p>¿Seguro que quieres borrar este usuario?</p>
            <div class="botones-form">
                <form id="formBorrarUsuario" method="post" action="borrar_usuario.php">
                    <input type="hidden" name="id" id="borrarUsuarioId">
                    <button type="submit" class="btn-modal">Sí, borrar</button>
                </form>
                <button type="button" class="btn-modal" onclick="cerrarBorrarUsuarioModal()">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- Modal para crear usuario -->
    <div id="crearUsuarioModal" class="modal oculto">
        <div class="modal-contenido"></div>
    </div>

    <!-- Scripts -->
    <script src="js/mensajes.js"></script>
    <script src="js/mostrar_buscados.js"></script>
    <script src="js/mostrar_datos.js"></script>
    <script src="js/modales.js"></script>
    <script src="js/tabs.js"></script>
    <script src="js/mostrar_listas.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const modalToOpen = document.body.dataset.modalOpen;
            if (modalToOpen === "perfil") {
                abrirPerfilModal();
            }
        });
    </script>
</body>

</html>