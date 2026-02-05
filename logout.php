<?php
// Iniciar la sesión
session_name("MM");
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Redirigir al usuario al formulario de inicio de sesión
header("location: /Mensajeria_Masiva/Sesion/login.html");
exit;
?>
