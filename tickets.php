<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit();
}
// Incluir la conexión a la base de datos
include_once("db-connect.php");
include_once("auth.php");

$conn->set_charset("utf8mb4");
// Obtener el conteo de tickets
$ticketsCountQuery = $conn->query("SELECT COUNT(*) as count FROM `tickets`");
$ticketsCountRow = $ticketsCountQuery->fetch_assoc();
$ticketsCount = $ticketsCountRow['count'];
?>

    <h2 class="text-light pt-5 pb-2 text-center">Agregar Participantes</h2>
    <hr>

    <div class="card rounded-0">
        <div class="card-header rounded-0">
            <div class="d-flex justify-content-between align-items-end">

                <div class="col-lg-12 col-md-10 col-sm-8 col-xs-12">

                    <div class="input-group mb-3" style="justify-content: flex-start;">

                        <div class="me-5 card-title"><b>Lista de Participantes</b></div>
                        <div class="mb-3">
                            <button class="btn btn-danger rounded-pill border-0 shadow-sm-0" id="new_ticket"><i class="fa-solid fa-plus-square"></i> Agregar Ticket</button>
                            <button class="btn btn-success rounded-pill border-0 shadow-sm-0" id="load_csv"><i class="fa-solid fa-file-csv"></i> Cargar CSV</button>
                            <button class="btn btn-danger rounded-pill border-0 shadow-sm-0" id="delete_all_tickets" <?= ($ticketsCount == 0) ? 'disabled' : '' ?>><i class="fa-solid fa-trash"></i> Eliminar Todos</button>
                            <button id="generateTicketsBtn" class="btn btn-primary rounded-pill border-0 shadow-sm">
                                <i class="fa-solid fa-ticket"></i> Generar Tickets
                            </button>

                        </div>
                        <div class="mb-3">
                            <span id="generateMessage" class="ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body rounded-0">
            <div class="container-fluid">
                <!--Mostrar notificacion de cargue csv satisfactorio o erroneo-->
                <div id="notification"></div>

                <?php if (isset($_SESSION['success_msg'])) : ?>
                    <div class="alert alert-success rounded-0"><?= $_SESSION['success_msg'] ?></div>
                    <?php unset($_SESSION['success_msg']); ?>
                <?php endif; ?>
                <div class="table-responsive">
                    <table id="tablaParticipantes" class="table table-striped table-hover table-bordered w-100 text-center">
                        <thead>
                            <tr class="bg-warning bg-gradient text-white">
                                <th class="text-center">#</th>
                                <th class="text-center">Número Identificación</th>
                                <th class="text-center">Nombre Completo</th>
                                <th class="text-center">Agencia</th>
                                <th class="text-center">Oportunidades</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- Modal para cargar CSV -->
<div class="modal fade rounded-0" id="csvModal" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable rounded-0">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h1 class="modal-title fs-5">Cargar Participantes desde CSV</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body rounded-0">
                <div class="container-fluid">
                    <form id="csvForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Archivo CSV</label>
                            <input type="file" class="form-control rounded-0" id="csv_file" name="fileData" accept=".csv" required>
                        </div>
                        <div id="csvMessage"></div> <!-- Contenedor para mensajes de éxito -->
                    </form>
                </div>
            </div>
            <div class="modal-footer rounded-0">
                <button type="button" class="btn btn-success" id="btnCargarCSV">Cargar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para cargar Ticket Manual -->
<div class="modal fade rounded-0" id="ticketModal" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable rounded-0">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h1 class="modal-title fs-5" id="ticketModalTitle"></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body rounded-0">
                <div class="container-fluid">
                    <form action="" id="ticketForm">
                        <input type="hidden" name="id">

                        <!-- Código -->
                        <div class="mb-3">
                            <label for="code" class="control-label">Número de Identificación</label>
                            <input type="text" class="form-control rounded-0" id="code" name="code" required>
                        </div>

                        <!-- Nombre -->
                        <div class="mb-3">
                            <label for="name" class="control-label">Nombre Completo</label>
                            <input type="text" class="form-control rounded-0" id="name" name="name" required>
                        </div>

                        <!-- Agencia -->
                        <div class="mb-3">
                            <label for="agencia" class="control-label">Agencia</label>
                            <select class="form-control rounded-0" id="agencia" name="agencia" required>
                                <option value="" disabled selected>Seleccione una agencia</option>
                                <option value="Vélez">Vélez</option>
                                <option value="Alto Jordan">Alto Jordán</option>
                                <option value="Landazuri">Landázuri</option>
                                <option value="Bolivar">Bolívar</option>
                                <option value="Peñon">Peñón</option>
                                <option value="Chipata">Chipatá</option>
                                <option value="Baborsa">Barbosa</option>
                                <option value="Santa Helena">Santa Helena</option>
                                <option value="Cimitarra">Cimitarra</option>
                                <option value="El Carmen de Chucuri">El Carmen de Chucurí</option>
                            </select>
                        </div>

                        <!-- Número de Oportunidades -->
                        <div class="mb-3">
                            <label for="oportunidades" class="control-label">Número de Oportunidades</label>
                            <input type="number" class="form-control rounded-0" id="oportunidades" name="oportunidades" min="1" value="1" required>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer rounded-0">
                <button type="submit" form="ticketForm" class="btn btn-danger">Guardar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para confirmar eliminación de todos los tickets -->
<div class="modal fade rounded-0" id="deleteAllModal" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable rounded-0">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h1 class="modal-title fs-5">Eliminar Todos los Participantes</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body rounded-0">
                <p>¿Estás seguro de que quieres eliminar todos los Participantes? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer rounded-0">
                <form action="delete_all_tickets.php" method="POST">
                    <button type="submit" class="btn btn-danger">Eliminar Todos</button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>
<!--Se utiliza para abrir el modal y para buscar-->
<script>
    document.getElementById('load_csv').addEventListener('click', function() {
        var excelModal = new bootstrap.Modal(document.getElementById('csvModal'));
        excelModal.show();
    });
    document.getElementById('delete_all_tickets').addEventListener('click', function() {
        var deleteAllModal = new bootstrap.Modal(document.getElementById('deleteAllModal'));
        deleteAllModal.show();
    });
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#btnCargarCSV').on('click', function() {
            var fileInput = $('#csv_file');
            var file = fileInput[0].files[0]; // Obtener el primer archivo seleccionado

            // Verificar si se ha seleccionado un archivo
            if (!file) {
                $('#csvMessage').html('<div class="alert alert-danger mt-3">Por favor, seleccione un archivo CSV.</div>');
                setTimeout(function() {
                    $('#csvMessage').addClass('d-none'); // Ocultar notificación después de unos segundos
                }, 2000); // Ocultar notificación después de 5 segundos (5000 milisegundos)
                return; // Detener la ejecución si no hay archivo seleccionado
            }
            // Restablecer mensaje de error al seleccionar un archivo
            fileInput.on('change', function() {
                $('#csvMessage').empty(); // Limpiar mensajes anteriores
            });

            var formData = new FormData($('#csvForm')[0]);

            $.ajax({
                type: 'POST',
                url: 'import_csv.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Mostrar notificación justo arriba de la tabla
                    if (response.success) {
                        $('#notification').html('<div class="alert alert-success mt-3">' + response.success + '</div>');
                        setTimeout(function() {
                            $('#notification').addClass('d-none'); // Ocultar notificación después de unos segundos
                        }, 5000); // Ocultar notificación después de 5 segundos (5000 milisegundos)
                    } else if (response.error) {
                        $('#notification').html('<div class="alert alert-danger mt-3">' + response.error + '</div>');
                        setTimeout(function() {
                            $('#notification').addClass('d-none'); // Ocultar notificación después de unos segundos
                        }, 5000); // Ocultar notificación después de 5 segundos (5000 milisegundos)
                    }
                    // Actualizar el estado del botón Eliminar Todos
                    var ticketsCount = response.tickets_count;
                    if (ticketsCount > 0) {
                        $('#delete_all_tickets').prop('disabled', false);
                    } else {
                        $('#delete_all_tickets').prop('disabled', true);
                    }


                    // Actualizar la tabla de participantes
                    $.ajax({
                        type: 'GET',
                        url: 'reload_table.php', // Script para cargar nuevamente la tabla
                        success: function(data) {
                            $('#tablaParticipantes').html(data); // Actualizar el contenido de la tabla
                            // Cerrar el modal
                            $('#csvModal').modal('hide');
                        },
                        error: function(xhr, status, error) {
                            console.log(xhr.responseText);
                            // Manejar errores de actualización de la tabla si es necesario
                        }
                    });
                    if (ticketsCount > 0) {
                        $('#delete_all_tickets').prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    $('#notification').html('<div class="alert alert-danger mt-3">Error al cargar el archivo CSV.</div>');
                }
            });
        });
    });

    $(document).ready(function() {
        $('#generateTicketsBtn').on('click', function() {
            var btn = $(this);
            $.ajax({
                url: 'generate_tickets.php',
                method: 'GET',
                success: function(response) {
                    // Mostrar mensaje en notificación
                    $('#generateMessage').text(response).removeClass('text-danger').addClass('text-success');

                    // Deshabilitar el botón después de generar
                    btn.prop('disabled', false);

                    // Ocultar la notificación después de 5 segundos
                    setTimeout(function() {
                        $('#generateMessage').fadeOut(function() {
                            $(this).text('').show();
                        });
                    }, 5000);
                },
                error: function(xhr) {
                    $('#generateMessage').text('Error al generar tickets.').removeClass('text-success').addClass('text-danger');
                }
            });
        });
    });
</script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {

    // Inicializar DataTable
    var tabla = $('#tablaParticipantes').DataTable({
        processing: true,
        serverSide: true,
        ajax: 'tickets_server.php',
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[2, 'asc']], // orden por nombre
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    });

    // ==========================
    // EDITAR TICKET
    // ==========================
    $('#tablaParticipantes').on('click', '.edit_ticket', function() {
        var ticketId = $(this).data('id');

        $.ajax({
            url: 'get_ticket.php',
            method: 'GET',
            dataType: 'json',
            data: { id: ticketId },
            success: function(data) {
                $('#ticketModalTitle').text('Editar Ticket');
                $('#ticketForm [name="id"]').val(data.id);
                $('#ticketForm [name="code"]').val(data.code);
                $('#ticketForm [name="name"]').val(data.name);
                $('#ticketForm [name="agencia"]').val(data.agencia);
                $('#ticketForm [name="oportunidades"]').val(data.oportunidades);

                var ticketModal = new bootstrap.Modal(document.getElementById('ticketModal'));
                ticketModal.show();
            },
            error: function(xhr) {
                alert('Error al obtener los datos del ticket');
            }
        });
    });

    // ==========================
    // ELIMINAR TICKET
    // ==========================
    $('#tablaParticipantes').on('click', '.delete_ticket', function() {
        var ticketId = $(this).data('id');

        if (confirm('¿Estás seguro de eliminar este ticket?')) {
            $.ajax({
                url: 'delete_ticket.php',
                method: 'POST',
                data: { id: ticketId },
                success: function(response) {
                    // Recargar DataTable
                    tabla.ajax.reload(null, false);
                },
                error: function(xhr) {
                    alert('Error al eliminar el ticket');
                }
            });
        }
    });

    // ==========================
    // GUARDAR TICKET (CREAR O EDITAR)
    // ==========================
    $('#ticketForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'save_ticket.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#ticketModal').modal('hide');
                tabla.ajax.reload(null, false); // recargar sin resetear paginación
            },
            error: function(xhr) {
                alert('Error al guardar el ticket');
            }
        });
    });

});

</script>