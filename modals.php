    
    <!-- Modal Ruleta (animationModal) -->
    <div class="modal fade" id="animationModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-light p-3">
                <div class="modal-body">
                    <h5 class="text-center mb-3">🎡 Girando la ruleta...</h5>
                    <div id="rouletteContainer" class="d-flex overflow-auto p-2" style="white-space: nowrap; height:160px; border-radius:10px; border:2px dashed rgba(255,255,255,0.08);">
                        <!-- tarjetas se insertan aquí -->
                    </div>
                    <p class="text-center mt-3 mb-0 text-muted">Mostrando participantes... la ruleta se detendrá en el ganador</p>
                </div>
            </div>
        </div>
    </div>
 
    <!-- Modal Ganador -->
    <div class="modal fade rounded-0" id="winnerModal" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-light shadow-lg rounded-4 border-0">
        <div class="modal-header border-warning border-2">
            <h5 class="modal-title fw-bold text-warning">
            🏆 Ganadores
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <!-- Ganador principal -->
            <div class="mb-4">
            <h6 class="fw-bold">Ganador actual:</h6>
            <div id="draw_winner" class="card bg-secondary text-light shadow-sm p-3 border-start border-4 border-warning">
                <!-- Aquí se inserta con JS el nombre del ganador -->
            </div>
            </div>

            <!-- Lista de posibles ganadores en formato tarjeta -->
            <h6 class="fw-bold mb-3">Seleccionar participante:</h6>
            <div id="winner_select_list" class="row g-3">
            <!-- Aquí se llenarán las tarjetas de jugadores dinámicamente con JS -->
            <!-- Ejemplo de tarjeta -->
            <!--
            <div class="col-md-6">
                <div class="card bg-dark border border-warning shadow-sm h-100 selectable-card" data-id="1">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning">🎉 Nombre Jugador</h5>
                    <p class="card-text">Correo o info extra</p>
                </div>
                </div>
            </div>
            -->
            </div>
        </div>

        <div class="modal-footer">
            <div id="error-alert" class="alert alert-danger d-none w-100"></div>
            <button type="button" class="btn btn-warning fw-bold" id="saveWinner">💾 Guardar Ganador(es)</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
    </div>



    <!-- Modal Asociado/Premio (actualizado) -->
    <div class="modal fade" id="asociadoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title">🎁 Gestionar Asociados y Premios</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="asociadoForm" class="row g-3 mb-3">
                        <input type="hidden" id="editingId" value=""> <!-- usado para editar -->
                        <div class="col-md-6">
                            <label for="nuevo_tipo_asociado" class="form-label">Tipo de Asociado</label>
                            <input type="text" id="nuevo_tipo_asociado" name="tipo_asociado" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nuevo_premio" class="form-label">Premio</label>
                            <input type="text" id="nuevo_premio" name="premio" class="form-control" required>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success" id="asociadoSubmit">➕ Agregar</button>
                            <button type="button" class="btn btn-secondary" id="asociadoCancelEdit" style="display:none;">✖ Cancelar</button>
                        </div>
                    </form>

                    <div id="asociadoMessage" class="mb-2"></div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle text-dark bg-white">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width:60px">#</th>
                                    <th>Tipo de Asociado</th>
                                    <th>Premio</th>
                                    <th style="width:160px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="asociadoTableBody">
                                <!-- Filas cargadas por PHP al abrir modal o por AJAX -->
                                <?php
                                // carga inicial para el modal (si ya estás dentro de página con $conn)
                                $aq = $conn->query("SELECT * FROM asociado_premio ORDER BY id DESC");
                                $n = 1;
                                while ($a = $aq->fetch_assoc()):
                                ?>
                                    <tr data-id="<?= $a['id'] ?>">
                                        <td class="text-center"><?= $n++ ?></td>
                                        <td class="tipo"><?= htmlspecialchars($a['tipo_asociado']) ?></td>
                                        <td class="premio"><?= htmlspecialchars($a['premio']) ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-primary edit-btn" data-id="<?= $a['id'] ?>" data-tipo="<?= htmlspecialchars($a['tipo_asociado'], ENT_QUOTES) ?>" data-premio="<?= htmlspecialchars($a['premio'], ENT_QUOTES) ?>">✏️ Editar</button>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $a['id'] ?>">🗑️ Eliminar</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentPage = 1;

        function loadTickets(page = 1) {
            const agency = $('#agency').val();
            const exclude_winners = $('#exclude_winners').is(':checked') ? 1 : 0;

            $.get('draw_ajax.php', {
                agency,
                exclude_winners,
                page
            }, function(data) {
                const res = JSON.parse(data);
                $('#ticket-table-body').html(res.tickets);
                $('#total-participants').text(res.total_unique);
                $('#visible-participants').text(res.total_records);

                // Paginación
                let paginationHtml = '';
                if (res.total_pages > 1) {
                    paginationHtml += `<li class="page-item ${res.current_page==1?'disabled':''}"><a class="page-link" href="#" data-page="${res.current_page-1}">Anterior</a></li>`;
                    for (let i = Math.max(1, res.current_page - 2); i <= Math.min(res.total_pages, res.current_page + 2); i++) {
                        paginationHtml += `<li class="page-item ${i==res.current_page?'active':''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                    }
                    paginationHtml += `<li class="page-item ${res.current_page==res.total_pages?'disabled':''}"><a class="page-link" href="#" data-page="${res.current_page+1}">Siguiente</a></li>`;
                }
                $('#pagination').html(paginationHtml);
                currentPage = res.current_page;
            });
        }

        $(document).ready(function() {
            loadTickets();

            $('#agency, #exclude_winners').on('change', function() {
                loadTickets(1); // resetear a página 1 al cambiar filtro
            });

            $(document).on('click', '#pagination a', function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                if (page >= 1) loadTickets(page);
            });
        });

        $(document).ready(function() {
            $('#saveConfig').on('click', function() {
                const username = $('#newUsername').val().trim();
                const password = $('#newPassword').val().trim();
                const confirm = $('#confirmPassword').val().trim();

                if (password !== confirm) {
                    $('#configMessage').html('<div class="alert alert-danger">Las contraseñas no coinciden.</div>');
                    return;
                }

                $.ajax({
                    url: 'update_user.php', // Archivo PHP para actualizar usuario/contraseña
                    method: 'POST',
                    data: {
                        username,
                        password
                    },
                    success: function(res) {
                        $('#configMessage').html('<div class="alert alert-success">Usuario y contraseña actualizados exitosamente.</div>');
                        // Limpiar campos
                        $('#configForm')[0].reset();
                    },
                    error: function(xhr) {
                        $('#configMessage').html('<div class="alert alert-danger">Error al actualizar usuario.</div>');
                    }
                });
            });
        });


        
    </script>

    <!-- Modal Configuración -->
    <div class="modal fade" id="configModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title">Configuración de Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="configMessage" class="mb-2"></div>
                    <form id="configForm">
                        <div class="mb-3">
                            <label for="newUsername" class="form-label">Nuevo Usuario</label>
                            <input type="text" class="form-control" id="newUsername" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="newPassword" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" id="saveConfig">Guardar Cambios</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    