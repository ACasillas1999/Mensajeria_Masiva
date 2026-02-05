<?php
// Iniciar la sesión de forma segura
session_name("MM");
session_start();

// Verificar si el usuario no está logeado
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Si no está logeado, redirigir al formulario de inicio de sesión
    header("location: /Mensajeria_Masiva/Sesion/login.html");
    exit;
}

// Conexión a la base de datos
require_once __DIR__ . "/Conexiones/Conexion.php";

// Verificar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $puesto = $_POST['Puesto'];
    $nombre = $_POST['Nombre'];
    $numero = $_POST['Numero'];

    // Verificar que los campos no estén vacíos
    if (!empty($puesto) && !empty($nombre) && !empty($numero)) {
        // Insertar el nuevo empleado en la base de datos
        $sql = "INSERT INTO empleados (Puesto, Nombre, Numero) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $puesto, $nombre, $numero);
        
        if ($stmt->execute()) {
            // Redirigir al listado de empleados con un mensaje de éxito
            echo '<script>alert("Empleado agregado correctamente."); window.location.href = "Listado.php";</script>';
        } else {
            echo '<script>alert("Error al agregar empleado. Inténtalo de nuevo.");</script>';
        }

        // Cerrar la consulta
        $stmt->close();
    } else {
        echo '<script>alert("Por favor, rellena todos los campos.");</script>';
    }
}

// Cerrar la conexión a la base de datos
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<link rel="stylesheet" href="styles2.css">
    <meta charset="UTF-8">
    <link rel="icon" href="/Mensajeria_Masiva/Img/whatsapp.png" type="image/x-icon">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <div class="bg-img"></div>
    <title>Agregar Empleado</title>
    <style>
        form {
            width: 300px;
            margin: 0 auto;
        }

        label, input {
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }

        input[type="text"] {
            padding: 10px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 10px;
            background-color: #005aa3;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #004080;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .button-container button {
            background-color: #005aa3;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            margin-left: 10px;
        }

        .button-container button:hover {
            background-color: #004080;
        }

        h1 {
            text-align: center;
        }
    </style>
</head>
<body>
<div class = 'container'>
<h1>Agregar Empleado</h1>

<!-- Formulario para agregar empleado -->
<form action="Formulario_Agregar_Empleado.php" method="POST">
    <label for="Puesto">Puesto:</label>
    <input type="text" id="Puesto" name="Puesto" required>

    <label for="Nombre">Nombre:</label>
    <input type="text" id="Nombre" name="Nombre" required>

    <label for="Numero">Número:</label>
    <input type="text" id="Numero" name="Numero" required>

    <input type="submit" value="Agregar Empleado">
</form>

<!-- Botón para volver al listado de empleados -->
<div class="button-container">
    <button onclick="window.location.href='Listado.php'">Volver al Listado</button>
</div>
</div>
</body>
</html>
