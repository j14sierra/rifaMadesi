<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
include_once("db-connect.php");
include_once("auth.php");
$conn->set_charset("utf8mb4");

$agency = isset($_GET['agency']) ? $_GET['agency'] : '';
$exclude_winners = isset($_GET['exclude_winners']) ? intval($_GET['exclude_winners']) : 1;
$page = isset($_GET['page']) ? max(1,intval($_GET['page'])) : 1;
$perPage = 50;

$where = [];
if ($exclude_winners) $where[] = "ticket_id NOT IN (SELECT ticket_id FROM winners)";
if ($agency) $where[] = "agencia = '".$conn->real_escape_string($agency)."'";
$whereSQL = $where ? " WHERE ".implode(" AND ", $where) : "";

// Total registros
$totalQry = $conn->query("SELECT COUNT(*) AS total FROM tickets_oportunidades {$whereSQL}");
$total_records = $totalQry->fetch_assoc()['total'];

// Total participantes únicos
$uniqueQry = $conn->query("SELECT COUNT(DISTINCT code) AS total_unique FROM tickets_oportunidades {$whereSQL}");
$total_unique = $uniqueQry->fetch_assoc()['total_unique'];

// Paginación
$total_pages = ceil($total_records / $perPage);
$offset = ($page-1)*$perPage;

// Traer tickets
$ticketsQry = $conn->query("SELECT * FROM tickets_oportunidades {$whereSQL} ORDER BY RAND() LIMIT $offset,$perPage");
$ticketsHtml = '';
$index = $offset+1;
while ($row = $ticketsQry->fetch_assoc()) {
    $ticketsHtml .= '<tr class="ticket-item text-center" data-id="'.$row['ticket_id'].'" data-code="'.$row['code'].'" data-agencia="'.$row['agencia'].'">';
    $ticketsHtml .= '<td>'.$index++.'</td>';
    $ticketsHtml .= '<td>'.htmlspecialchars($row['code']).'</td>';
    $ticketsHtml .= '<td>'.htmlspecialchars($row['name']).'</td>';
    $ticketsHtml .= '<td>'.htmlspecialchars($row['agencia']).'</td>';
    $ticketsHtml .= '</tr>';
}

echo json_encode([
    'tickets' => $ticketsHtml,
    'total_unique' => $total_unique,
    'total_records' => $total_records,
    'current_page' => $page,
    'total_pages' => $total_pages
]);
?>
