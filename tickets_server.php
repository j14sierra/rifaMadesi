<?php
require_once("db-connect.php");

$draw = $_GET['draw'] ?? 1;
$start = $_GET['start'] ?? 0;
$length = $_GET['length'] ?? 10;
$searchValue = $_GET['search']['value'] ?? '';

$where = "";
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $where = "WHERE code LIKE '%$searchValue%' OR name LIKE '%$searchValue%'";
}

$totalRecords = $conn->query("SELECT COUNT(*) AS cnt FROM tickets")->fetch_assoc()['cnt'];
$totalFiltered = $totalRecords;

if (!empty($where)) {
    $totalFiltered = $conn->query("SELECT COUNT(*) AS cnt FROM tickets $where")->fetch_assoc()['cnt'];
}

$query = "SELECT * FROM tickets $where ORDER BY name ASC LIMIT $start, $length";
$result = $conn->query($query);

$data = [];
$i = $start + 1;
while ($row = $result->fetch_assoc()) {
    $acciones = '<div class="btn-group btn-group-sm">
        <button class="btn btn-outline-danger rounded-0 btn-sm edit_ticket" data-id="'.$row['id'].'" type="button">
            <i class="fa-solid fa-edit"></i>
        </button>
        <button class="btn btn-outline-danger rounded-0 btn-sm delete_ticket" data-id="'.$row['id'].'" type="button">
            <i class="fa-solid fa-trash"></i>
        </button>
    </div>';

    $data[] = [
        $i++,
        $row['code'],
        $row['name'],
        $row['agencia'],
        $row['oportunidades'],
        $acciones
    ];
}

$response = [
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
];

header('Content-Type: application/json');
echo json_encode($response);
$conn->close();
