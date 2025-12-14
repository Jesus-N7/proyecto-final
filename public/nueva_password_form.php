<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

// Obtener errores y valores de la sesión
$errores = $_SESSION['errores_nueva'] ?? [];
$valores = $_SESSION['valores_nueva'] ?? [];

// Limpiar para que no se repitan
unset($_SESSION['errores_nueva'], $_SESSION['valores_nueva']);
?>

<section class="nueva-password-contenido">
    <h3 class="nueva-password-titulo">Nueva contraseña</h3>

    <?php if (!empty($_SESSION['mensaje_exito'])): ?>
        <div class="mensaje exito"><?= htmlspecialchars($_SESSION['mensaje_exito']) ?></div>
        <?php unset($_SESSION['mensaje_exito']); ?>
    <?php endif; ?>

    <?php if (!empty($errores['general'])): ?>
        <div class="mensaje error"><?= htmlspecialchars($errores['general']) ?></div>
    <?php endif; ?>

    <form action="nueva_password.php" method="POST">
        <div class="campo">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email"
                value="<?= htmlspecialchars($valores['email'] ?? '') ?>" required>
        </div>

        <div class="campo">
            <label for="password">Nueva contraseña:</label>
            <input type="password" name="password" id="password" required minlength="8">
            <?php if (!empty($errores['password'])): ?>
                <small class="mensaje error"><?= htmlspecialchars($errores['password']) ?></small>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="password2">Repite la contraseña:</label>
            <input type="password" name="password2" id="password2" required minlength="8">
            <?php if (!empty($errores['password2'])): ?>
                <small class="mensaje error"><?= htmlspecialchars($errores['password2']) ?></small>
            <?php endif; ?>
        </div>

        <div class="nueva-password-boton">
            <button class="btn-sesion" type="submit">Actualizar contraseña</button>
        </div>
    </form>
</section>