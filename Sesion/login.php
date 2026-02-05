<?php
session_name("MM");
session_start();
require_once __DIR__ . "/../Conexiones/Conexion.php";

// Verificar si se han enviado los datos de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener el nombre de usuario y la contraseña del formulario
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Preparar y ejecutar la consulta SQL utilizando una consulta preparada
    $sql = "SELECT id, password, Rol FROM usuarios WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // Verificar si se encontró un usuario con ese nombre de usuario
    if ($stmt->num_rows == 1) {
        // Vincular variables de resultado
        $stmt->bind_result($id, $stored_password, $Rol);
        $stmt->fetch();

        // Verificar si la contraseña coincide
        if (password_verify($password, $stored_password)) {
            // Las credenciales son correctas, iniciar sesión
            $_SESSION["loggedin"] = true;
            $_SESSION["username"] = $username; //Almacena usuario de la sesión
            $_SESSION["Rol"] = $Rol;

            // Redirigir según el rol del usuario
            if ($Rol == 'Admin') {
                header("location: ../Index.php");
            } elseif ($Rol == 'Test') {
                header("location: ../Index.php");
            } else {
                header("location: ../index.php");
            }
            exit;
        } else {
            // Las credenciales son incorrectas, mostrar un mensaje de error
            header("location: Error.html");
            exit;
        }
    } else {
        // Las credenciales son incorrectas, redirigir a Error.html
        header("location: Error.html");
        exit;
    }

    // Cerrar la consulta preparada
    $stmt->close();
}
?>
