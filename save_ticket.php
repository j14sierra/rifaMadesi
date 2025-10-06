<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
require_once('db-connect.php');
include_once("auth.php");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $code = addslashes($conn->real_escape_string($_POST['code']));
    $name = addslashes($conn->real_escape_string($_POST['name']));
    $agencia = addslashes($conn->real_escape_string($_POST['agencia']));
    $oportunidades = (int) $_POST['oportunidades'];
    $id= $_POST['id'];

    if(!empty($id)){
        // Verifica que el código no esté duplicado en otro registro
        $check = $conn->query("SELECT id FROM `tickets` WHERE `code` = '{$code}' AND `id` != '{$id}'");
        $sql = "UPDATE `tickets` 
                SET `code` = '{$code}', 
                    `name` = '{$name}', 
                    `agencia` = '{$agencia}', 
                    `oportunidades` = '{$oportunidades}' 
                WHERE `id` = '{$id}'";
    }else{
        // Verifica que el código no esté duplicado
        $check = $conn->query("SELECT id FROM `tickets` WHERE `code` = '{$code}'");
        $sql = "INSERT INTO `tickets` (`code`, `name`, `agencia`, `oportunidades`) 
                VALUES ('{$code}', '{$name}', '{$agencia}', '{$oportunidades}')";
    }

    if($check->num_rows > 0){
        $response['status'] = 'failed';
        $response['error'] = 'Número de identificación ya ingresado';
    }else{
        $save = $conn->query($sql);
        if($save){
            $response['status'] = 'success';
            if(empty($id))
                $_SESSION['success_msg'] = "Nuevo participante agregado satisfactoriamente";
            else
                $_SESSION['success_msg'] = "Participante actualizado satisfactoriamente";
        }else{
            $response['status'] = 'error';
            $response['error'] = 'Fallo al guardar el participante. Error: '.$conn->error;
        }
    }
    echo json_encode($response);
}
$conn->close();
?>
