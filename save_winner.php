<?php
require_once("db-connect.php");
include_once("auth.php");
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['winners'], $_POST['draw']) || !is_array($_POST['winners'])) {
        $response['message'] = 'Datos incompletos o incorrectos.';
        echo json_encode($response);
        exit;
    }

    $winners = $_POST['winners']; // array
    $draw = intval($_POST['draw']);
    $tipo_asociado = isset($_POST['tipo_asociado']) ? $conn->real_escape_string($_POST['tipo_asociado']) : '';
    $premio = isset($_POST['premio']) ? $conn->real_escape_string($_POST['premio']) : '';

    try {
        foreach ($winners as $ticket_id) {
            $ticket_id = intval($ticket_id);

            // Verificar si ya existe en este sorteo
            $checkQuery = $conn->query("SELECT * FROM `winners` WHERE `ticket_id` = $ticket_id AND `draw` = $draw");
            if ($checkQuery->num_rows > 0) continue;

            // Traer datos del ticket
            $ticketQry = $conn->query("SELECT `agencia`, `oportunidades` FROM `tickets` WHERE `id` = $ticket_id LIMIT 1");
            if ($ticketQry && $ticketQry->num_rows > 0) {
                $ticket = $ticketQry->fetch_assoc();
                $agencia = $conn->real_escape_string($ticket['agencia']);
                $oportunidades = isset($ticket['oportunidades']) ? intval($ticket['oportunidades']) : 1;

                // Insertar ganador con asociado/premio
                $conn->query("
                    INSERT INTO `winners` 
                    (`ticket_id`, `agencia`, `tipo_asociado`, `premio`, `oportunidades`, `draw`) 
                    VALUES ($ticket_id, '$agencia', '$tipo_asociado', '$premio', $oportunidades, $draw)
                ");
            }
        }

        $response['status'] = 'success';
        $response['message'] = 'Ganador(es) guardado(s) correctamente.';

    } catch (Exception $e) {
        $response['message'] = 'Error al guardar: ' . $e->getMessage();
    }

} else {
    $response['message'] = 'Error: No se enviaron datos.';
}

echo json_encode($response);
$conn->close();
?>
