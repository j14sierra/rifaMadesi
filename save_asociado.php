<?php
include_once("db-connect.php");
include_once("auth.php");
$conn->set_charset("utf8mb4");

$tipo_asociado = trim($_POST['tipo_asociado'] ?? '');
$premio = trim($_POST['premio'] ?? '');

if ($tipo_asociado == '' || $premio == '') {
    echo json_encode(['status'=>'error','message'=>'Todos los campos son obligatorios']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO asociado_premio (tipo_asociado, premio) VALUES (?, ?)");
$stmt->bind_param("ss", $tipo_asociado, $premio);

if ($stmt->execute()) {
    echo json_encode([
        'status'=>'success',
        'id'=>$stmt->insert_id,
        'tipo_asociado'=>$tipo_asociado,
        'premio'=>$premio
    ]);
} else {
    echo json_encode(['status'=>'error','message'=>'Error al guardar']);
}

$stmt->close();
$conn->close();
