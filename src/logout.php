<?php
session_start();

//eliminar todas las variables de sesión
session_unset();

//destruir la sesión
session_destroy();

//redirigir la sesión
header("Location: ../public/index.php");
exit();
