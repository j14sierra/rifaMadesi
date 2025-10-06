<?php

include_once("db-connect.php");
include_once("auth.php");
if (isset($_POST['ticket_id'])) {
    $ticket_id = $_POST['ticket_id'];

    // Validar que el ticket_id sea un número entero
    if (!is_numeric($ticket_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Ticket ID inválido.']);
        exit;
    }

    // Preparar la consulta para eliminar el ganador usando ticket_id
    $query = "DELETE FROM `winners` WHERE ticket_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        echo json_encode(['status' => 'error', 'message' => 'Error al preparar la consulta.']);
        exit;
    }

    // Asociamos el parámetro y ejecutamos
    $stmt->bind_param("i", $ticket_id);

    if ($stmt->execute()) {
        // Si la eliminación fue exitosa
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar el ganador.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se recibió el ticket_id del participante.']);
}
?>