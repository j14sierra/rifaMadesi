<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
include_once("db-connect.php");
include_once("auth.php");
$conn->set_charset("utf8mb4");

$winnersCount = isset($_GET['winnersCount']) ? intval($_GET['winnersCount']) : 1;
$agency = isset($_GET['agency']) ? $_GET['agency'] : '';
$exclude_winners = isset($_GET['exclude_winners']) ? intval($_GET['exclude_winners']) : 1;

// Filtros
$where = [];
if ($exclude_winners) $where[] = "ticket_id NOT IN (SELECT ticket_id FROM winners)";
if ($agency) $where[] = "agencia = '".$conn->real_escape_string($agency)."'";
$whereSQL = $where ? " WHERE ".implode(" AND ", $where) : "";

// Traer participantes
$participantsQry = $conn->query("SELECT * FROM tickets_oportunidades {$whereSQL} ORDER BY RAND() LIMIT $winnersCount");
$winners = [];

while($row = $participantsQry->fetch_assoc()){
    $winners[] = [
        'ticket_id' => $row['ticket_id'],
        'name' => $row['name'],
        'code' => $row['code'],
        'agencia' => $row['agencia']
    ];
}

echo json_encode([
    'success' => !empty($winners),
    'winners' => $winners
]);
