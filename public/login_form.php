<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
require_once __DIR__ . '/../src/funciones.php';

// Obtener errores y valores de la sesión
$errores = $_SESSION['errores_login'] ?? [];
$valores = $_SESSION['valores_login'] ?? [];

// Limpiar para que no se repitan
unset($_SESSION['errores_login'], $_SESSION['valores_login']);
?>

<section class="login-contenido">
    <h3 class="login-titulo">Iniciar sesión</h3>

    <?php if (!empty($_SESSION['mensaje_exito'])): ?>
        <div class="mensaje exito"><?= htmlspecialchars($_SESSION['mensaje_exito']) ?></div>
        <?php unset($_SESSION['mensaje_exito']); ?>
    <?php endif; ?>

    <?php if (!empty($errores['general'])): ?>
        <div class="mensaje error"><?= htmlspecialchars($errores['general']) ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="campo">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email"
                value="<?= htmlspecialchars($valores['email'] ?? '') ?>" required>
            <?php if (!empty($errores['email'])): ?>
                <small class="mensaje error"><?= htmlspecialchars($errores['email']) ?></small>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required>
            <?php if (!empty($errores['password'])): ?>
                <small class="mensaje error"><?= htmlspecialchars($errores['password']) ?></small>
            <?php endif; ?>
        </div>

        <div class="login-boton">
            <button class="btn-sesion" type="submit">Iniciar sesión</button>
        </div>
    </form>

    <div class="enlaces-cuenta">
        <p>
            <a href="#recuperar" onclick="abrirRecuperarModal(); return false;">
                ¿Olvidaste la contraseña?
            </a>
        </p>
        <p>
            <a href="#registro" onclick="abrirRegistroModal(); return false;">
                ¿No tienes cuenta?
            </a>
        </p>
    </div>
</section>