<?php 
$conexion = mysqli_connect("localhost", "root", "", "salud");
if (!$conexion) {
    echo "error al conectarse";
    exit;
}

// -------------------------------
// FUNCIONES
// -------------------------------
function calcularIMC($peso, $talla) {
    // Si meten talla en metros (ej: 1.56), lo convertimos a cm
    if ($talla < 3) { 
        $talla = $talla * 100;
    }

    if ($talla <= 0) return 0;

    $talla_m = $talla / 100;
    return $peso / ($talla_m * $talla_m);
}

function clasificacionIMC($imc) {
    if ($imc == 0) return "No válido";
    if ($imc < 18.5) return "Bajo peso";
    if ($imc < 25) return "Normal";
    if ($imc < 30) return "Sobrepeso";
    return "Obesidad";
}

// -------------------------------
// GUARDAR REGISTRO
// -------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $talla = $_POST['talla'];
    $direccion = $_POST['direccion'];

    $imc = calcularIMC($peso, $talla);
    $clasificacion = clasificacionIMC($imc);

    $sql = "INSERT INTO datos (Nombre_a, apellidos, edad, peso, talla, imc, clasificacion, direccion)
            VALUES ('$nombre', '$apellidos', '$edad', '$peso', '$talla', '$imc', '$clasificacion', '$direccion')";

    if ($conexion->query($sql) === TRUE) {
        echo "<p style='color: green; text-align:center;'> Datos guardados correctamente.</p>";
    } else {
        echo "<p style='color: red; text-align:center;'> Error al guardar: " . $conexion->error . "</p>";
    }
}

// -------------------------------
// ELIMINAR REGISTRO
// -------------------------------
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM datos WHERE id = $id";
    if ($conexion->query($sql) === TRUE) {
        echo "<p style='color: red; text-align:center;'> Registro eliminado correctamente.</p>";
    }
}

// -------------------------------
// ACTUALIZAR REGISTRO
// -------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $talla = $_POST['talla'];
    $direccion = $_POST['direccion'];

    $imc = calcularIMC($peso, $talla);
    $clasificacion = clasificacionIMC($imc);

    $sql = "UPDATE datos SET 
            Nombre_a='$nombre', 
            apellidos='$apellidos', 
            edad='$edad', 
            peso='$peso', 
            talla='$talla', 
            imc='$imc',
            clasificacion='$clasificacion',
            direccion='$direccion'
            WHERE id=$id";

    if ($conexion->query($sql) === TRUE) {
        echo "<p style='color: green; text-align:center;'> Datos modificados correctamente.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Importancia de la Salud</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #d7f3e3;
            margin: 0;
            padding: 0;
        }

        header {
            background: url('https://images.unsplash.com/photo-1576765607924-3f7b44c86a8b?auto=format&fit=crop&w=1000&q=60');
            background-size: cover;
            color: white;
            text-align: center;
            padding: 60px 20px;
            text-shadow: 2px 2px 5px black;
        }

        main {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px gray;
        }

        h1, h2 {
            text-align: center;
            color: #0077b6;
        }

        form {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 7px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 10px;
            padding: 10px 20px;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .guardar { background-color: #0077b6; }
        .modificar { background-color: #4caf50; }
        .eliminar { background-color: #e63946; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ccc;
            text-align: center;
            padding: 10px;
        }

        th {
            background-color: #0077b6;
            color: white;
        }

        footer {
            text-align: center;
            padding: 15px;
            background-color: #0077b6;
            color: white;
            margin-top: 30px;
        }

        .botones a {
            text-decoration: none;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            margin: 2px;
            display: inline-block;
        }

        .botones a:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
<header>
    <h1> La Importancia de la Salud </h1>
</header>

<main>
    <section>
        <p>
            La salud es muy importante porque nos permite disfrutar de la vida y sentirnos bien.
            Para mantenerla debemos comer bien, hacer ejercicio, dormir suficiente y cuidar nuestra mente.
        </p>
    </section>

    <!-- SECCIÓN AÑADIDA: ENLACES OFICIALES -->
    <section style="margin-top:20px; text-align:center;">
        <h2>Centros de Salud Oficiales</h2>
        <p>Consulta información confiable en páginas oficiales:</p>

        <div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
            <a href="https://www.gob.mx/salud" target="_blank" style="background:#0077b6; color:white; padding:10px 15px; border-radius:8px; text-decoration:none;">
                Secretaría de Salud (México)
            </a>

            <a href="https://www.imss.gob.mx/" target="_blank" style="background:#2a9d8f; color:white; padding:10px 15px; border-radius:8px; text-decoration:none;">
                IMSS
            </a>

            <a href="https://www.gob.mx/issste" target="_blank" style="background:#264653; color:white; padding:10px 15px; border-radius:8px; text-decoration:none;">
                ISSSTE
            </a>

            <a href="https://www.who.int/es" target="_blank" style="background:#1d3557; color:white; padding:10px 15px; border-radius:8px; text-decoration:none;">
                Organización Mundial de la Salud
            </a>
        </div>
    </section>
    <!-- FIN DE SECCIÓN AÑADIDA -->

    <h2> Registrar datos</h2>

<?php
// FORMULARIO DE ACTUALIZACIÓN
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $resultado = $conexion->query("SELECT * FROM datos WHERE id = $id");
    $fila = $resultado->fetch_assoc();
?>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $fila['Nombre_a']; ?>" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="<?php echo $fila['apellidos']; ?>" required>

        <label>Edad:</label>
        <input type="text" name="edad" value="<?php echo $fila['edad']; ?>" required>

        <label>Peso (kg):</label>
        <input type="text" name="peso" value="<?php echo $fila['peso']; ?>" required>

        <label>Talla (cm):</label>
        <input type="text" name="talla" value="<?php echo $fila['talla']; ?>" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?php echo $fila['direccion']; ?>" required>

        <button type="submit" name="actualizar" class="modificar">Guardar Cambios</button>
    </form>

<?php
} else {
// FORMULARIO NUEVO
?>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>

        <label>Edad:</label>
        <input type="text" name="edad" required>

        <label>Peso (kg):</label>
        <input type="text" name="peso" required>

        <label>Talla (cm):</label>
        <input type="text" name="talla" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" required>

        <button type="submit" name="guardar" class="guardar">Guardar Datos</button>
    </form>
<?php
}
?>

    <h2> Datos Guardados</h2>

    <table>
        <tr>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Edad</th>
            <th>Peso (kg)</th>
            <th>Talla (cm)</th>
            <th>IMC</th>
            <th>Clasificación</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>

<?php
$result = $conexion->query("SELECT * FROM datos");

if ($result->num_rows > 0) {
    while($fila = $result->fetch_assoc()) {
        $imc_valor = floatval($fila['imc']); // evitar error
        echo "<tr>
                <td>{$fila['Nombre_a']}</td>
                <td>{$fila['apellidos']}</td>
                <td>{$fila['edad']}</td>
                <td>{$fila['peso']}</td>
                <td>{$fila['talla']}</td>
                <td>" . number_format($imc_valor, 2) . "</td>
                <td>{$fila['clasificacion']}</td>
                <td>{$fila['direccion']}</td>
                <td class='botones'>
                    <a href='?editar={$fila['id']}' style='background-color:#4caf50;'>Modificar</a>
                    <a href='?eliminar={$fila['id']}' style='background-color:#e63946;' onclick='return confirm(\"¿Seguro que quieres eliminar este registro?\");'>Eliminar</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No hay datos registrados todavía</td></tr>";
}
?>
    </table>
</main>

</body>
</html>

<?php
$conexion->close();
?>
