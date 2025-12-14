<div class="perfil-info">
    <img src="<?= htmlspecialchars($_SESSION['usuario']['avatar'] ?? 'img/default-avatar.png') ?>"
        alt="Avatar" class="avatar-perfil">

    <p><strong>Nombre completo:</strong>
        <?= htmlspecialchars($_SESSION['usuario']['nombre'] ?? '') ?>
        <?= htmlspecialchars($_SESSION['usuario']['apellidos'] ?? '') ?></p>

    <p><strong>Fecha de nacimiento:</strong>
        <?= htmlspecialchars($_SESSION['usuario']['fecha_nacimiento'] ?? 'No definido') ?></p>

    <p><strong>Nombre de usuario:</strong>
        <?= htmlspecialchars($_SESSION['usuario']['nombre_usuario'] ?? 'No definido') ?></p>

    <p><strong>País:</strong>
        <?= htmlspecialchars($_SESSION['usuario']['pais'] ?? 'No definido') ?></p>

    <p><strong>Email:</strong>
        <?= htmlspecialchars($_SESSION['usuario']['email'] ?? 'No definido') ?></p>

    <button class="btn-modificar" onclick="abrirPerfilModal()">Modificar datos</button>

</div>