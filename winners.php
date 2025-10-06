<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
include_once("db-connect.php");
include_once("auth.php");
// Obtener el conteo de tickets
$ticketsCountQuery = $conn->query("SELECT COUNT(*) as count FROM `winners`");
$ticketsCountRow = $ticketsCountQuery->fetch_assoc();
$ticketsCount = $ticketsCountRow['count'];

function ordinal($int = 1)
{
    $last_digit = substr($int, -1, 1);
    switch ($last_digit) {
        case 1:
            $str = $int . "er";
            break;
        case 2:
            $str = $int . "do";
            break;
        case 3:
            $str = $int . "ro";
            break;
        default:
            $str = $int . "to";
            break;
    }
    return $str;
}
?>



    <h2 class="text-light pt-5 pb-2 text-center">Ganadores</h2>
    <hr>
    <!-- Notificación de satisfacción -->
    <div id="notification" class="alert alert-success alert-dismissible fade show d-none" role="alert">
        Registros de ganadores limpiados correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="card rounded-0">
        <div class="card-header rounded-0">
            <div class="d-flex justify-content-between align-items-end">
                <div class="col-auto flex-shrink-1 flex-grow-1">
                    <b>Total ganadores: <span id="totalGanadores"><?= $ticketsCount ?></span> </b>
                </div>
                <div class="col-auto">
                    <!-- Botones para exportar -->
                    <a href="export.php?type=excel" class="me-2 btn btn-success rounded-pill border-0 shadow-sm-0">
                        <i class="fa-solid fa-file-excel"></i> Exportar Excel
                    </a>
                    <a href="export.php?type=pdf" class="me-2 btn btn-danger rounded-pill border-0 shadow-sm-0">
                        <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                    </a>
                </div>
                <div class="col-auto">
                    <button id="btnLimpiar" type="button" class="me-2 btn btn-danger rounded-pill border-0 shadow-sm-0" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" <?= ($ticketsCount == 0) ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-trash"></i> Limpiar Registros
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body rounded-0">
            <div class="container-fluid">
                <div class="table-responsive">
                    <table id="tablaGanadores" class="table table-striped table-bordered table-hover w-100">
                        <colgroup>
                            <col width="5%">
                            <col width="5%">
                            <col width="20%">
                            <col width="20%">
                            <col width="15%">
                            <col width="20%">
                            <col width="20%">
                            <col width="20%">
                            <col width="40%">
                        </colgroup>
                        <thead>
                            <tr class="bg-danger bg-gradient text-white">
                                <th class="text-center">#</th>
                                <th class="text-center">Turno</th>
                                <th class="text-center">Identificación</th>
                                <th class="text-center">Nombre</th>
                                <th class="text-center">Agencia</th>
                                <th class="text-center">Oportunidades</th>
                                <th class="text-center">Asociado</th>
                                <th class="text-center">Premio</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $qry = $conn->query("SELECT t.*, w.draw, w.tipo_asociado, w.premio FROM `winners` w  INNER JOIN `tickets` t ON w.ticket_id = t.id ORDER BY ABS(w.`draw`) ASC");
                            if ($qry->num_rows > 0) :
                                $i = 1; // contador simple para ítems
                                while ($row = $qry->fetch_assoc()) :
                            ?>
                                    <tr class="text-center">
                                        <th class="text-center"><?= $i ?></th> <!-- Aquí mostramos el item -->
                                        <th class="text-center"><?= ordinal($row['draw']) ?></th>
                                        <td><?= $row['code'] ?></td>
                                        <td><?= $row['name'] ?></td>
                                        <td><?= $row['agencia'] ?></td>
                                        <td><?= $row['oportunidades'] ?></td>
                                        <td><?= $row['tipo_asociado'] ?></td>
                                        <td><?= $row['premio'] ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-danger btn-sm" data-ticket-id="<?= $row['id'] ?>" onclick="eliminarParticipante(<?= $row['id'] ?>)">
                                                <i class="fa-solid fa-trash"></i> Eliminar
                                            </button>
                                        </td>
                                    </tr>
                            <?php
                                    $i++; // incrementar contador
                                endwhile;
                            endif;
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


<!-- Modal de confirmación para limpiar registros -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmar limpieza de registros</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que quieres limpiar todos los registros de ganadores? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <!-- Botón para confirmar la limpieza -->
                <button type="button" class="btn btn-danger" onclick="limpiarRegistros()">Confirmar Limpiar Registros</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    function limpiarRegistros() {
        // Desactivar el botón de limpiar
        $('#btnLimpiar').prop('disabled', true);

        $.ajax({
            url: 'limpiar_ganadores.php', // URL del archivo PHP que realiza la limpieza
            type: 'POST',
            dataType: 'json', // Tipo de datos esperados del servidor
            success: function(response) {
                console.log(response); // Mostrar respuesta en la consola (opcional)

                if (response.status === 'success') {
                    $('#confirmDeleteModal').modal('hide'); // Ocultar modal
                    $('#notification').removeClass('d-none'); // Mostrar notificación
                    setTimeout(function() {
                        $('#notification').addClass('d-none'); // Ocultar notificación después de unos segundos
                    }, 5000); // Ocultar notificación después de 5 segundos (5000 milisegundos)

                    // Limpiar la tabla después de eliminar los registros
                    $('#tablaGanadores tbody').empty();
                } else {
                    alert('Error: ' + response.message); // Mostrar mensaje de error (puede personalizarse)
                    // Activar el botón de limpiar nuevamente en caso de error
                    $('#btnLimpiar').prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText); // Mostrar mensaje de error en la consola (opcional)
                alert('Error al intentar limpiar registros: ' + error); // Mensaje de error genérico (puede personalizarse)
                // Activar el botón de limpiar nuevamente en caso de error
                $('#btnLimpiar').prop('disabled', false);
            }
        });
    }


    function eliminarParticipante(ticket_id) {
        if (confirm('¿Estás seguro de que quieres eliminar este participante?')) {
            $.ajax({
                url: 'eliminar_participante.php', // Archivo PHP que elimina el registro
                type: 'POST',
                data: {
                    ticket_id: ticket_id
                }, // Enviar el ticket_id del participante
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // Si la eliminación fue exitosa, eliminamos la fila de la tabla
                        
                        $('tr').each(function() {
                            // Compara el ticket_id del botón con el ticket_id en la fila
                            if ($(this).find('button').data('ticket-id') === ticket_id) {
                                $(this).remove(); // Eliminar la fila correspondiente
                            }
                        });
                        alert('Participante eliminado correctamente.');
                        location.reload();
                    } else {
                        alert('Error: ' + response.message); // Mostrar mensaje de error
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error al intentar eliminar el participante: ' + error); // Manejo de errores
                }
            });
        }
    }

  
</script>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
      $(document).ready(function() {
        $('#tablaGanadores').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            },
            pageLength: 10, // cantidad por página
            lengthMenu: [5, 10, 25, 50, 100], // opciones del selector
            order: [
                [1, 'asc']
            ], // orden por Turno
            responsive: true
        });
    });
</script>
