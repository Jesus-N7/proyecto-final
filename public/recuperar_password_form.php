<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

// Obtener errores y valores de la sesión
$errores = $_SESSION['errores_recuperar'] ?? [];
$valores = $_SESSION['valores_recuperar'] ?? [];

// Limpiar para que no se repitan
unset($_SESSION['errores_recuperar'], $_SESSION['valores_recuperar']);
?>

<section class="recuperar-contenido">
    <h3 class="recuperar-titulo">Recuperar contraseña</h3>

    <?php if (!empty($_SESSION['mensaje_exito'])): ?>
        <div class="mensaje exito"><?= htmlspecialchars($_SESSION['mensaje_exito']) ?></div>
        <?php unset($_SESSION['mensaje_exito']); ?>
    <?php endif; ?>

    <?php if (!empty($errores['general'])): ?>
        <div class="mensaje error"><?= htmlspecialchars($errores['general']) ?></div>
    <?php endif; ?>

    <form action="recuperar_password.php" method="POST">
        <div class="campo">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email"
                value="<?= htmlspecialchars($valores['email'] ?? '') ?>" required>
            <?php if (!empty($errores['email'])): ?>
                <small class="mensaje error"><?= htmlspecialchars($errores['email']) ?></small>
            <?php endif; ?>
        </div>

        <div class="recuperar-boton">
            <button class="btn-sesion" type="submit">Enviar</button>
        </div>
    </form>
</section>