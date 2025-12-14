<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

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

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="lista-buscados"></div>
    </main>

    <?php include 'footer.php'; ?>

    <!-- Scripts -->
    <script src="js/mostrar_buscados.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const q = "<?= htmlspecialchars($q) ?>";
            if (q) {
                obtenerJuegos(q).then(mostrarJuegosPortada);
            }
        });
    </script>

    <script src="js/mensajes.js"></script>
    <script src="js/mostrar_buscados.js"></script>
    <script src="js/mostrar_datos.js"></script>
    <script src="js/modales.js"></script>
</body>

</html>