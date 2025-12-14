<?php
//validar email
function validarEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

//validar longitud contraseña
function longPassword($password, $minLenght = 8)
{
    if (strlen($password) < $minLenght) {
        return false;
    }
    return true;
}

function validarFechaNacimiento(string $fecha): bool
{
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
    $errores = DateTime::getLastErrors();

    if (!$fechaObj || !empty($errores['warning_count']) || !empty($errores['error_count'])) {
        return false; // formato inválido
    }

    if ($fechaObj > new DateTime()) {
        return false; // fecha futura
    }

    return true;
}

//valida que los campos requeridos no estén vacíos.
function validarCamposRequeridos(array $campos, array $erroresExistentes = []): array
{
    foreach ($campos as $nombre => $valor) {
        if (trim($valor) === '' && empty($erroresExistentes[$nombre])) {
            $erroresExistentes[$nombre] = "El campo " . str_replace('_', ' ', $nombre) . " es obligatorio.";
        }
    }
    return $erroresExistentes;
}

function validarImagen($nombreArchivo)
{
    $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
    return in_array($extension, ['jpg', 'jpeg', 'png']);
}
