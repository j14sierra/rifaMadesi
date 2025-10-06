
<?php

require_once('db-connect.php');
include_once("auth.php");
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $delete = $conn->query("DELETE FROM `tickets` where id = '{$id}'");
    if ($delete) {
        $response['status'] = 'success';
        $_SESSION['success_msg'] = "Participante eliminado correctamente";
    } else {
        $response['error'] = 'Error: ' . $conn->error;
    }
}
echo json_encode($response);
$conn->close();
?>
