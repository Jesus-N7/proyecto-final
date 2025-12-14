<?php
require_once __DIR__ . '/../config/conexion_db.php';

$db = conectar();

// Obtener todos los usuarios
$stmt = $db->query("SELECT id, nombre, apellidos, nombre_usuario, email, rol FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="tabla-usuarios-wrapper">
  <table class="tabla-usuarios">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Usuario</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td data-label="ID"><?= htmlspecialchars($u['id']) ?></td>
          <td data-label="Nombre"><?= htmlspecialchars($u['nombre']) ?></td>
          <td data-label="Apellidos"><?= htmlspecialchars($u['apellidos']) ?></td>
          <td data-label="Usuario"><?= htmlspecialchars($u['nombre_usuario']) ?></td>
          <td data-label="Email"><?= htmlspecialchars($u['email']) ?></td>
          <td data-label="Rol"><?= htmlspecialchars($u['rol']) ?></td>
          <td data-label="Acciones">
            <?php if ($_SESSION['usuario']['id'] != $u['id']): ?>
              <button class="btn-editar" onclick="abrirEditarUsuarioModal(<?= $u['id'] ?>)">Editar</button>
              <button class="btn-borrar" onclick="abrirBorrarUsuarioModal(<?= $u['id'] ?>)">Borrar</button>
            <?php else: ?>
              <button class="btn-editar" onclick="abrirEditarUsuarioModal(<?= $u['id'] ?>)">Editar</button>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="botones-form">
  <button class="btn-crear" onclick="abrirCrearUsuarioModal()">Crear nuevo usuario</button>
</div>