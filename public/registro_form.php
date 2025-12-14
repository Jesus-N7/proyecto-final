<?php
require_once(__DIR__ . '/../src/init.php');

// Obtener errores de la sesión
$errores = $_SESSION['errores'] ?? [];
unset($_SESSION['errores']);

// Obtener valores previos del formulario
$valores = [
    'nombre' => $_SESSION['valores']['nombre'] ?? '',
    'apellidos' => $_SESSION['valores']['apellidos'] ?? '',
    'pais' => $_SESSION['valores']['pais'] ?? '',
    'fecha_nacimiento' => $_SESSION['valores']['fecha_nacimiento'] ?? '',
    'email' => $_SESSION['valores']['email'] ?? '',
    'nombre_usuario' => $_SESSION['valores']['nombre_usuario'] ?? ''
];
unset($_SESSION['valores']);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>

<body>

    <section class="registro-contenido">
        <h3 class="registro-titulo">Registro de usuario</h3>

        <?php if (!empty($_SESSION['mensaje_exito'])): ?>
            <div class="mensaje exito"><?= htmlspecialchars($_SESSION['mensaje_exito']) ?></div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <?php if (!empty($errores['general'])): ?>
            <div class="mensaje error"><?= htmlspecialchars($errores['general']) ?></div>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <div class="registro-datos">
                <fieldset class="registro-fieldset">
                    <legend class="registro-legend">Datos personales</legend>

                    <div class="campo">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($valores['nombre']) ?>" maxlength="50" required>
                        <?php if (!empty($errores['nombre'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['nombre']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="campo">
                        <label for="apellidos">Apellidos:</label>
                        <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($valores['apellidos']) ?>" maxlength="100" required>
                        <?php if (!empty($errores['apellidos'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['apellidos']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="campo">
                        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="<?= htmlspecialchars($valores['fecha_nacimiento']) ?>" required>
                        <?php if (!empty($errores['fecha_nacimiento'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['fecha_nacimiento']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="campo">
                        <label for="pais">País:</label>
                        <select class="select-paises" name="pais" id="pais" required>
                            <option value="">-- Selecciona tu país --</option>
                            <?php
                            $paises = ['España', 'Francia', 'Italia', 'Inglaterra', 'Alemania', 'Portugal', 'Argentina', 'México'];
                            foreach ($paises as $pais) {
                                $selected = $valores['pais'] === $pais ? 'selected' : '';
                                echo "<option value=\"$pais\" $selected>$pais</option>";
                            }
                            ?>
                        </select>
                        <?php if (!empty($errores['pais'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['pais']) ?></small>
                        <?php endif; ?>
                    </div>
                </fieldset>

                <fieldset class="registro-fieldset ">
                    <legend class="registro-legend">Datos de acceso</legend>

                    <div class="campo">
                        <label for="nombre_usuario">Nombre usuario:</label>
                        <input type="text" name="nombre_usuario" id="nombre_usuario" value="<?= htmlspecialchars($valores['nombre_usuario']) ?>" maxlength="50" required>
                        <?php if (!empty($errores['nombre_usuario'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['nombre_usuario']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="campo">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email-registro" value="<?= htmlspecialchars($valores['email']) ?>" maxlength="150" required>
                        <?php if (!empty($errores['email'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['email']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="campo">
                        <label for="password">Contraseña:</label>
                        <input type="password" name="password" id="password-registro" required minlength="8">
                        <?php if (!empty($errores['password'])): ?>
                            <small class="mensaje error"><?= htmlspecialchars($errores['password']) ?></small>
                        <?php endif; ?>
                    </div>
                </fieldset>
            </div>

            <div class="registro-boton">
                <button class="btn-sesion" type="submit">Registrarme</button>
            </div>
        </form>
    </section>

</body>

</html>