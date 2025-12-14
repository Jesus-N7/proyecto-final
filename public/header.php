<header class="encabezado">
    <!-- Logo -->
    <div class="logo-contenido">
        <a href="index.php" class="logo">
            <span class="pixel">PIXEL</span>
            <span class="glitch" data-text="FEAR">FEAR</span>
        </a>
    </div>

    <!-- Contenedor del botón y menú -->
    <div class="menu-container">
        <button class="btn-hamburguesa" onclick="toggleMenu()">☰</button>

        <div class="header-contenido fadeInUp" id="menuDesplegable">

            <?php if (!empty($_SESSION['usuario'])): ?>
                <!-- Si está logueado -->
                <div class="usuario-bienvenida">
                    <span class="nombre-sesion">Hello, <?= htmlspecialchars($_SESSION['usuario']['nombre_usuario']) ?></span>
                    <a href="perfil_usuario.php">
                        <img src="<?= htmlspecialchars($_SESSION['usuario']['avatar']) ?>"
                            alt="Avatar" class="usuario-avatar">
                    </a>
                    <a href="../src/logout.php" class="btn-logout">Sign out</a>
                </div>
            <?php else: ?>
                <!-- Si no está logueado -->
                <div class="inicio-registro">
                    <button type="button" class="btn-modal" onclick="abrirLoginModal()">Sign in</button>
                </div>
            <?php endif; ?>

            <!-- Buscador -->
            <form class="buscador" id="form-buscador">
                <input type="search" name="q" class="sin-focus" required>
                <button class="btn-buscador" type="submit">🔎︎</button>
            </form>

        </div>
    </div>
</header>