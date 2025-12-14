<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';
$conexion = conectar();


// Obtener usuario
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Usuario no especificado.</p>";
    return;
}

// Solo admin puede editar otros usuarios
if ($_SESSION['usuario']['rol'] !== 'admin' && $id != $_SESSION['usuario']['id']) {
    echo "<p>No tienes permisos para editar este usuario.</p>";
    return;
}

$stmt = $conexion->prepare("SELECT nombre, apellidos, fecha_nacimiento, nombre_usuario, email, avatar, rol FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "<p>Usuario no encontrado.</p>";
    return;
}
?>

<h2 class="titulo-modificar">Editar Usuario</h2>

<form action="admin_editar_usuario.php?id=<?= htmlspecialchars($id) ?>" method="post" enctype="multipart/form-data" class="registro-datos">

    <div class="campo">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
    </div>

    <div class="campo">
        <label for="apellidos">Apellidos:</label>
        <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($usuario['apellidos']) ?>" required>
    </div>

    <div class="campo">
        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="<?= htmlspecialchars($usuario['fecha_nacimiento']) ?>" required>
    </div>

    <div class="campo">
        <label for="nombre_usuario">Nombre de usuario:</label>
        <input type="text" name="nombre_usuario" id="nombre_usuario" value="<?= htmlspecialchars($usuario['nombre_usuario']) ?>" required>
    </div>

    <div class="campo">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
    </div>

    <div class="campo">
        <label for="avatar">Avatar:</label>
        <input type="file" name="avatar" id="avatar" accept="image/*">
    </div>

    <?php if ($_SESSION['usuario']['rol'] === 'admin'): ?>
        <div class="campo">
            <label for="rol">Rol:</label>
            <select name="rol" id="rol">
                <option value="usuario" <?= $usuario['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?= $usuario['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
    <?php endif; ?>

    <div class="botones-form">
        <button type="submit" class="btn-guardar">Guardar cambios</button>
        <button type="button" class="btn-cancelar" onclick="cerrarEditarUsuarioModal()">Cancelar</button>
    </div>
</form>