<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db-connect.php';
$conn->set_charset("utf8mb4");

$action = $_POST['action'] ?? '';

if (!$action) {
    echo json_encode(['status'=>'error','message'=>'Acción no especificada']);
    exit;
}

if ($action === 'add') {
    $tipo = trim($_POST['tipo_asociado'] ?? '');
    $premio = trim($_POST['premio'] ?? '');
    if ($tipo === '' || $premio === '') {
        echo json_encode(['status'=>'error','message'=>'Todos los campos son obligatorios']);
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO asociado_premio (tipo_asociado, premio) VALUES (?, ?)");
    $stmt->bind_param('ss', $tipo, $premio);
    if ($stmt->execute()) {
        echo json_encode(['status'=>'success','id'=>$stmt->insert_id,'tipo'=>$tipo,'premio'=>$premio]);
    } else {
        echo json_encode(['status'=>'error','message'=>$conn->error]);
    }
    $stmt->close();
    exit;
}

if ($action === 'edit') {
    $id = intval($_POST['id'] ?? 0);
    $tipo = trim($_POST['tipo_asociado'] ?? '');
    $premio = trim($_POST['premio'] ?? '');
    if ($id <= 0 || $tipo === '' || $premio === '') {
        echo json_encode(['status'=>'error','message'=>'Datos inválidos']);
        exit;
    }
    $stmt = $conn->prepare("UPDATE asociado_premio SET tipo_asociado = ?, premio = ? WHERE id = ?");
    $stmt->bind_param('ssi', $tipo, $premio, $id);
    if ($stmt->execute()) {
        echo json_encode(['status'=>'success','id'=>$id,'tipo'=>$tipo,'premio'=>$premio]);
    } else {
        echo json_encode(['status'=>'error','message'=>$conn->error]);
    }
    $stmt->close();
    exit;
}

if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['status'=>'error','message'=>'ID inválido']);
        exit;
    }
    $stmt = $conn->prepare("DELETE FROM asociado_premio WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        echo json_encode(['status'=>'success','id'=>$id]);
    } else {
        echo json_encode(['status'=>'error','message'=>$conn->error]);
    }
    $stmt->close();
    exit;
}

echo json_encode(['status'=>'error','message'=>'Acción desconocida']);
$conn->close();
