<?php
require_once(__DIR__ . '/../src/init.php');
?>

<h2 class="titulo-modificar">Modificar perfil</h2>
<form action="modificar_datos.php" method="post" enctype="multipart/form-data" class="form-perfil">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre"
        value="<?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>" required>

    <label for="apellidos">Apellidos:</label>
    <input type="text" name="apellidos" id="apellidos"
        value="<?= htmlspecialchars($_SESSION['usuario']['apellidos']) ?>" required>

    <label for="fecha_nacimiento">Fecha de nacimiento:</label>
    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
        value="<?= htmlspecialchars($_SESSION['usuario']['fecha_nacimiento']) ?>" required>

    <label for="nombre_usuario">Nombre de usuario:</label>
    <input type="text" name="nombre_usuario" id="nombre_usuario"
        value="<?= htmlspecialchars($_SESSION['usuario']['nombre_usuario']) ?>" required>

    <label for="avatar">Avatar:</label>
    <input type="file" name="avatar" id="avatar" accept="image/*">

    <label for="email">Email:</label>
    <input type="email" name="email" id="email"
        value="<?= htmlspecialchars($_SESSION['usuario']['email']) ?>" required>

    <div class="botones-form">
        <button type="submit" class="btn-guardar">Guardar cambios</button>
        <button type="button" class="btn-cancelar" onclick="cerrarPerfilModal()">Cancelar</button>
    </div>

</form>