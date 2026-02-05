<?php

ini_set('session.cookie_httponly', true); // Sólo permitir cookies de sesión vía HTTP
ini_set('session.cookie_secure', true); // Solo enviar cookies de sesión a través de conexiones HTTPS
session_name("MM");
session_start();

// Verificar si el usuario no está logeado
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Si no está logeado, redirigir al formulario de inicio de sesión
    header("location: /Mensajeria_Masiva/Sesion/login.html");
    exit;
}

require_once __DIR__ . "/Conexiones/Conexion.php";

// Recuperar puestos únicos que tienen empleados
$sql = "SELECT DISTINCT Puesto FROM empleados";
$result = $conn->query($sql);

// Cerrar conexión
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="/Mensajeria_Masiva/Img/whatsapp.png" type="image/x-icon">
    <title>Envio WP</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<div class="bg-img"></div>
<body class="fade-in">
<div class="background-image"></div>
<div class="overlay"></div>
<header class="header">
    <div class="logo">Envio Masivo WP</div>
    <nav class="navbar">
        <ul>
            <li class="logout-button">
                <form action="logout.php" method="post">
                    <input type="submit" value="Cerrar sesión">
                </form>
            </li>
        </ul>
    </nav>
</header>

<img src="\Mensajeria_Masiva\Img\Logo.png" alt="Choferes" style="display: block; margin: 0 auto; max-width: 30%; height: auto;">

<form action="Mensajes_WP/Mensaje_Masivo_WP.php" method="POST" onsubmit="return confirmarEnvio()">
    <label for="Puesto">Listado:</label>
    <select id="Puesto" name="Puesto" required onchange="updateEmpleados()">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<option value='" . $row["Puesto"] . "'>" . $row["Puesto"] . "</option>";
            }
        } else {
            echo "<option value=''>No hay puestos disponibles</option>";
        }
        ?>
    </select><br><br>

    <p id="empleados-info"></p>

    <label for="Template">Plantilla:</label><br>
    <select id="Template" name="Template" required>
        
        <option value="">Selecciona una plantilla</option>
         <option value="test_flow">test_flow</option>
        <option value="ga_notificacion ">ga_notificacion </option>
        <option value="conexion_encuesta">conexion_encuesta</option>
         <option value="gracias_cnx_2025_3 ">gracias_cnx_2025_3  </option>
            <option value="gracias_cnx_2025_2">gracias_cnx_2025_2 </option>
            <option value="gracias_cnx_2025">gracias_cnx_2025 </option>
        <option value="hello_world">Test</option>
           <option value="el_ingreso_temporal">el_ingreso_temporal</option>
           <option value="el_ingreso_temporal_mark">el_ingreso_temporal_mark</option>          
    </select><br><br>

    <input type="submit" value="Enviar">
</form>

<script>
function confirmarEnvio() {
    // Mostrar cuadro de confirmación
    return confirm("¿Estás seguro de que deseas enviar el mensaje?");
}
</script>

<button onclick="window.location.href='Listado.php'">
    Listados
</button>

</body>
</html>
