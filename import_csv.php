<?php
session_start(); // Iniciar la sesión si no está iniciada
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
// Incluir la conexión a la base de datos
include_once("db-connect.php");
include_once("auth.php");
// Array para mensajes de respuesta
    $response = array();
 
// Comprobar si se ha enviado un archivo
if (isset($_FILES['fileData']) && $_FILES['fileData']['error'] == 0) {
    $file = $_FILES['fileData']['tmp_name'];
    $handle = fopen($file, "r");

    // Saltar la primera línea si tiene encabezados
    fgetcsv($handle, 1000, ",");

    // Arrays para almacenar códigos para validación de duplicados
    $existingCodes = array();

    // Obtener códigos existentes en la base de datos para validación
    $existingQuery = $conn->query("SELECT code FROM tickets");
    while ($row = $existingQuery->fetch_assoc()) {
        $existingCodes[] = $row['code'];
    }

    // Procesar cada línea del archivo CSV
    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
        $code = utf8_encode($conn->real_escape_string($data[0]));
        $name = utf8_encode($conn->real_escape_string($data[1]));
        $agencia = utf8_encode($conn->real_escape_string($data[2]));
        $oportunidades = utf8_encode($conn->real_escape_string($data[3]));

        // Validar si el código ya existe en la base de datos
        if (in_array($code, $existingCodes)) {
            // Si existe, omitir la inserción y continuar con la siguiente línea
            continue;
        }

        // Insertar los datos en la base de datos
     
        $query = "INSERT INTO tickets (code, name, agencia, oportunidades) VALUES ('$code', '$name', '$agencia', '$oportunidades')";
        if ($conn->query($query)) {
            // Actualizar el array de códigos existentes
            $existingCodes[] = $code;
        } else {
            // Si hay un error en la inserción, guardar el mensaje de error en el array de respuesta
            $response['error'] = "Error al insertar los datos: " . $conn->error;
            break;
        }
    }

    // Cerrar el archivo
    fclose($handle);
    // Si no hay errores, guardar un mensaje de éxito en el array de respuesta
    if (!isset($response['error'])) {
        $response['success'] = "Datos cargados exitosamente.";
    }
    
} else {
    $response['error'] = "Error al cargar el archivo.";
    
}

$result = $conn->query("SELECT COUNT(*) AS count FROM tickets");
$row = $result->fetch_assoc();
$response['tickets_count'] = $row['count'];

// Devolver la respuesta en formato JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
