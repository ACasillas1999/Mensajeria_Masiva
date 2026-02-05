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

// Obtener el término de búsqueda, si existe
$search_term = isset($_GET['search']) ? $_GET['search'] : '';
$selected_puesto = isset($_GET['puesto']) ? $_GET['puesto'] : '';

// Consultar puestos únicos para el filtro
$puestos_sql = "SELECT DISTINCT Puesto FROM empleados";
$puestos_result = $conn->query($puestos_sql);

// Construir la consulta SQL con el filtro
$sql = "SELECT ID, Puesto, Nombre, Numero FROM empleados WHERE (Nombre LIKE ? OR Puesto LIKE ?)";
$params = array("%" . $search_term . "%", "%" . $search_term . "%");

if ($selected_puesto) {
    $sql .= " AND Puesto = ?";
    $params[] = $selected_puesto;
}

$stmt = $conn->prepare($sql);
$stmt->bind_param(str_repeat("s", count($params)), ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/Mensajeria_Masiva/Img/whatsapp.png" type="image/x-icon">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Empleados</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
          
        }

        .container {
            width: 80%;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.5);
            color: darkblue;
            text-align: center;
            position: relative; /* Para asegurar que el contenido esté sobre el fondo */
            z-index: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
        }

        table, th, td {
            border: 1px solid #005aa3;
            
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #005aa3;
            color: white;
        }

        button, .search-box input[type="submit"], .filter-box input[type="submit"] {
            background-color: #005aa3;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            margin: 10px 0;
        }

        button:hover, .search-box input[type="submit"]:hover, .filter-box input[type="submit"]:hover {
            background-color: #004080;
        }

        /* Estilos para los formularios de búsqueda y filtro */
        .search-filter-container {
            display: flex;
            gap: 20px; /* Espacio entre los formularios */
            margin-bottom: 20px;
        }

        .search-box input[type="text"], .filter-box select {
            padding: 10px;
            font-size: 16px;
            border-radius: 10px;
        }

        .search-box input[type="text"] {
            width: 300px;
        }

        .filter-box select {
            width: 300px;
        }

        .search-box input[type="submit"], .filter-box input[type="submit"] {
            padding: 10px 20px;
            background-color: #005aa3;
            color: white;
            border: none;
            cursor: pointer;
        }

        .search-box input[type="submit"]:hover, .filter-box input[type="submit"]:hover {
            background-color: #004080;
        }

        /* Contenedor de botones */
        .button-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        /* Fondo general */
        .bg-img {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('http://unsplash.it/1200x800') center center no-repeat;
            background-size: cover;
            z-index: -1; /* Asegura que la imagen de fondo esté detrás del contenido */
        }

        .bg-img:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-image: linear-gradient(to bottom right, #216321, #1100ff);
            opacity: 0.7;
            z-index: -1; /* Asegura que el gradiente esté detrás del contenido */
        }
    </style>
</head>
<body>
    <div class="bg-img"></div>
    <div class="container">
        <h1>Listado de Empleados</h1>

        <!-- Contenedor para búsqueda y filtro -->
        <div class="search-filter-container">
            <!-- Buscador -->
            <div class="search-box">
                <form action="Listado.php" method="GET">
                    <input type="text" name="search" placeholder="Buscar por nombre o puesto" value="<?php echo htmlspecialchars($search_term); ?>">
                    <input type="submit" value="Buscar">
                </form>
            </div>

            <!-- Filtro por puesto -->
            <div class="filter-box">
                <form action="Listado.php" method="GET">
                    <label for="puesto">Filtrar por Puesto:</label>
                    <select id="puesto" name="puesto">
                        <option value="">Todos los puestos</option>
                        <?php
                        while ($puesto_row = $puestos_result->fetch_assoc()) {
                            $selected = ($puesto_row['Puesto'] === $selected_puesto) ? 'selected' : '';
                            echo "<option value='" . $puesto_row['Puesto'] . "' " . $selected . ">" . $puesto_row['Puesto'] . "</option>";
                        }
                        ?>
                    </select>
                    <input type="submit" value="Filtrar">
                </form>
            </div>
        </div>

        <!-- Botones -->
        <div class="button-container">
            <button onclick="window.location.href='index.php'">Volver al Inicio</button>
            <button onclick="window.location.href='Formulario_Agregar_Empleado.php'">Agregar Empleado</button>
        </div>
        
        <!-- Tabla de empleados -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Puesto</th>
                    <th>Nombre</th>
                    <th>Número</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['ID'] . "</td>";
                        echo "<td>" . $row['Puesto'] . "</td>";
                        echo "<td>" . $row['Nombre'] . "</td>";
                        echo "<td>" . $row['Numero'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No se encontraron empleados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>