<?php
// Incluir la conexión a la base de datos
include_once("db-connect.php");
include_once("auth.php");
// Iniciar transacción
$conn->begin_transaction();

try {
    // Eliminar todos los registros de tickets_oportunidades
    $conn->query("DELETE FROM `tickets_oportunidades`");
    $conn->query("ALTER TABLE `tickets_oportunidades` AUTO_INCREMENT=1");

    // Eliminar todos los registros de tickets
    $conn->query("DELETE FROM `tickets`");
    $conn->query("ALTER TABLE `tickets` AUTO_INCREMENT=1");

    // Confirmar transacción
    $conn->commit();

    $_SESSION['success_msg'] = "Todos los tickets y oportunidades han sido eliminados exitosamente, y los autoincrementos reiniciados.";
} catch (Exception $e) {
    // Revertir cambios si hay error
    $conn->rollback();
    $_SESSION['error_msg'] = "Error al eliminar registros: " . $e->getMessage();
}

// Cerrar conexión
$conn->close();

// Redirigir de vuelta a la página principal
?>
<script>
location.replace('./?page=tickets');
</script>
