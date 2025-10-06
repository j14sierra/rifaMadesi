<?php

include_once("db-connect.php");
include_once("auth.php");
// Verificar si ya existen registros en tickets_oportunidades
$checkQry = $conn->query("SELECT COUNT(*) as total FROM tickets_oportunidades");
$checkRow = $checkQry->fetch_assoc();

if ($checkRow['total'] > 0) {
    echo "Los tickets ya fueron generados, no se pueden duplicar.";
    exit;
}

$qry = $conn->query("SELECT * FROM tickets");
$batchSize = 1000;
$insertValues = [];

if ($qry->num_rows > 0) {
    while ($row = $qry->fetch_assoc()) {
        $op = isset($row['oportunidades']) ? (int)$row['oportunidades'] : 1;
        for ($i = 0; $i < $op; $i++) {
            $ticketId = $row['id'];
            $code = $conn->real_escape_string($row['code']);
            $name = $conn->real_escape_string($row['name']);
            $agencia = $conn->real_escape_string($row['agencia']);

            $insertValues[] = "($ticketId, '$code', '$name', '$agencia')";

            if (count($insertValues) >= $batchSize) {
                $sql = "INSERT INTO tickets_oportunidades (ticket_id, code, name, agencia) VALUES " . implode(',', $insertValues);
                $conn->query($sql);
                $insertValues = [];
            }
        }
    }

    if (!empty($insertValues)) {
        $sql = "INSERT INTO tickets_oportunidades (ticket_id, code, name, agencia) VALUES " . implode(',', $insertValues);
        $conn->query($sql);
    }
}

echo "Tickets generados exitosamente.";
?>
