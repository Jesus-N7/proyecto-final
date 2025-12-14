<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';

// Solo admin puede crear usuarios
if (empty($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    echo "<p>No tienes permisos para crear usuarios.</p>";
    return;
}
?>

<h2 class="titulo-modificar">Crear Usuario</h2>

<form action="admin_crear_usuario.php" method="post" enctype="multipart/form-data" class="registro-datos">
    <div class="campo">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>
    </div>

    <div class="campo">
        <label for="apellidos">Apellidos:</label>
        <input type="text" name="apellidos" id="apellidos" required>
    </div>

    <div class="campo">
        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" required>
    </div>

    <div class="campo">
        <label for="nombre_usuario">Nombre de usuario:</label>
        <input type="text" name="nombre_usuario" id="nombre_usuario" required>
    </div>

    <div class="campo">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
    </div>

    <div class="campo">
        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password" required>
    </div>

    <div class="campo">
        <label for="avatar">Avatar:</label>
        <input type="file" name="avatar" id="avatar" accept="image/*">
    </div>

    <div class="campo">
        <label for="rol">Rol:</label>
        <select name="rol" id="rol">
            <option value="usuario">Usuario</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <div class="botones-form">
        <button type="submit" class="btn-guardar">Crear usuario</button>
        <button type="button" class="btn-cancelar" onclick="cerrarCrearUsuarioModal()">Cancelar</button>
    </div>
</form>