<?php

// Incluir archivo de conexión a la base de datos si es necesario
include_once("db-connect.php");
include_once("auth.php");
$response = array(); // Arreglo para almacenar la respuesta JSON

try {
    // Lógica para limpiar los registros de ganadores
    $sql = "TRUNCATE TABLE winners"; // Query para truncar (eliminar todos los registros) de la tabla 'winners'
    
    if ($conn->query($sql)) {
        $response['status'] = 'success';
        $response['message'] = 'Registros de ganadores limpiados correctamente.';
       // $sqly = "ALTER TABLE winners AUTO_INCREMENT=1"; // Query para inicializar el ID de la tabla en 1'
    } else {
        throw new Exception("Error al intentar limpiar registros: " . $conn->error);
    }
} catch (Exception $e) {
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
}

// Cerrar la conexión a la base de datos
$conn->close();

// Devolver la respuesta como JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
