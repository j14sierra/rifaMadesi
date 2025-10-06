var rdraw, ticket_id;

$(document).ready(function () {
    // --- Botón nuevo ticket ---
    $('#new_ticket').click(function () {
        $('#ticketModal').find('.modal-title').text("Agregar Participante")
        $('#ticketModal').modal('show')
    });

    $('#ticketModal').on("hide.bs.modal", function () {
        $('#ticketForm')[0].reset()
        $('#ticketModal').find('.modal-title').text("")
        $('#ticketModal').find('input:hidden').val("")
    });

    // --- Guardar ticket ---
    $('#ticketForm').submit(function (e) {
        e.preventDefault();
        var _this = $(this)
        var _modal = $('#ticketModal')
        _this.find('button').attr('disabled', true)
        _this.find('.alert').remove()
        var _msg = $('<div>').hide().addClass("rounded-0 alert")

        $.ajax({
            url: "save_ticket.php",
            method: "POST",
            data: _this.serialize(),
            dataType: "json",
            error: err => {
                console.error(err)
                _msg.text("Ocurrió un error guardando el Participante")
                _msg.addClass('alert-danger')
                _this.prepend(_msg)
                _msg.show('slideDown')
                _modal.find('button').attr('disabled', false)
            },
            success: function (resp) {
                if (!!resp.status) {
                    if (resp.status == 'success') {
                        location.replace('./?page=tickets')
                    } else {
                        _msg.addClass('alert-danger')
                        _msg.text(resp.error || "Ocurrió un error guardando el Participante")
                    }
                } else {
                    _msg.addClass('alert-danger').text("Ocurrió un error guardando el Participante")
                }
                if (_msg.text() != "") {
                    _this.prepend(_msg)
                    _msg.show('slideDown')
                }
                _modal.find('button').attr('disabled', false)
            }
        });
    });

    // --- Editar ticket ---
    $('.edit_ticket').click(function (e) {
        e.preventDefault()
        var _modal = $('#ticketModal')
        var id = $(this).attr('data-id')
        $.ajax({
            url: "get_ticket.php",
            method: "POST",
            data: { id: id },
            dataType: "json",
            error: err => {
                alert("Ocurrió un error obteniendo la información")
                console.error(err)
            },
            success: function (resp) {
                if (typeof resp == 'object' && !!resp.status) {
                    if (!!resp.data.id) _modal.find('input[name="id"]').val(resp.data.id)
                    if (!!resp.data.code) _modal.find('input[name="code"]').val(resp.data.code)
                    if (!!resp.data.name) _modal.find('input[name="name"]').val(resp.data.name)

                    $('#ticketModal').find('.modal-title').text("Editar Participante")
                    _modal.modal('show')
                } else {
                    alert("Ocurrió un error obteniendo los datos")
                    console.error(resp)
                }
            }
        });
    });

    // --- Eliminar ticket ---
    $('.delete_ticket').click(function (e) {
        e.preventDefault()
        var id = $(this).attr('data-id')
        if (confirm(`¿Desea eliminar este ticket?`) === true) {
            $.ajax({
                url: 'delete_ticket.php',
                method: "POST",
                data: { id: id },
                dataType: 'json',
                error: err => {
                    alert("Proceso de eliminación falló por un error desconocido")
                    console.error(err)
                },
                success: function (resp) {
                    if (!!resp.status) {
                        location.reload()
                    } else {
                        alert("Fallo eliminación del ticket por un error")
                        console.error(resp)
                    }
                }
            });
        }
    });



    // --- Lógica del sorteo ---

    // --- Botón Jugar ---
    $('#draw').on('click', function () {
        const winnersCount = parseInt($('#winners').val()) || 1;
        const agency = $('#agency').val();
        const exclude_winners = $('#exclude_winners').is(':checked') ? 1 : 0;

        $.get('raffle_draw.php', { winnersCount, agency, exclude_winners }, function (data) {
            const res = JSON.parse(data);

            if (res.success && res.winners.length > 0) {
                let listHtml = '';

                // Construir lista con checkbox para cada ganador
                res.winners.forEach((w, index) => {
                    listHtml += `
        <li class="mb-2">
            <input type="checkbox" class="winner-checkbox" 
                   data-id="${w.ticket_id}" 
                   data-name="${w.name}" 
                   data-code="${w.code}" 
                   data-agencia="${w.agencia}" 
                   checked>
            <label>
                <b>${index + 1}.</b> ${w.name} (${w.code}) - ${w.agencia} [ID: ${w.ticket_id}]
            </label>
        </li>
    `;
                });

                $('#winner_select_list').html(listHtml);

                // Mostrar modal
                const modal = new bootstrap.Modal(document.getElementById('winnerModal'));
                modal.show();
            } else {
                alert('No hay participantes disponibles para los filtros seleccionados.');
            }
        });
    });

    // --- Guardar ganador(es) ---
    // --- Guardar ganador(es) ---
    $('#saveWinner').click(function () {
        const selected = [];
        $('#winner_select_list .winner-checkbox:checked').each(function () {
            selected.push($(this).data('id')); // array de ticket_id
        });

        const rdraw = $('#rdraw').val();
        const tipo_asociado = $('#tipo_asociado option:selected').text();
        const premio = $('#premio').val();

        if (!selected.length || !rdraw) {
            alert("Debe seleccionar al menos un ganador");
            return;
        }

        $.ajax({
            url: 'save_winner.php',
            method: 'POST',
            data: {
                'winners[]': selected,
                draw: rdraw,
                tipo_asociado: tipo_asociado,
                premio: premio
            },
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    alert("Ganador(es) guardado(s) correctamente ✅");
                    const modal = bootstrap.Modal.getInstance(document.getElementById('winnerModal'));
                    modal.hide();
                    location.reload();
                } else {
                    $('#error-alert').text(resp.message || "No se pudo guardar el ganador").removeClass('d-none');
                    setTimeout(() => $('#error-alert').addClass('d-none'), 3000);
                }
            },
            error: function (err) {
                console.error("Error guardando ganador", err);
                alert("Ocurrió un error al guardar el ganador.");
            }
        });
    });





    $('#draw').click(function () {
        draw();
    });






    // --- Excluir ganadores sin recargar ---
    $('#exclude_winners').change(function () {
        currentPage = 1; // volver a la primera página
        fetchTickets();  // función AJAX que actualiza la tabla y totales
    });
});

$(function () {
    const $allRows = $('#ticket-table-body .ticket-item');
    let filteredRows = $allRows;
    const $pagination = $('#pagination');
    const rowsPerPage = 10;
    let currentPage = 1;

    // --- helper: actualizar contador ---
    function updateCount() {
        $('#participantsTotal').text(filteredRows.length);
    }

    // --- aplicar filtro por agencia ---
    function applyFilter() {
        const agencia = $('#agency').val();
        if (!agencia) {
            filteredRows = $allRows;
            $allRows.show();
        } else {
            filteredRows = $allRows.filter(function () {
                return String($(this).data('agencia')).trim() === String(agencia).trim();
            });
            $allRows.hide();
            filteredRows.show();
        }
        currentPage = 1;
        renderPagination();
        showPage(currentPage);
        updateCount();
    }

    function showPage(page) {
        currentPage = page;
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        $allRows.hide();
        filteredRows.each(function (i, el) {
            if (i >= start && i < end) $(el).show();
        });
    }

    function renderPagination() {
        $pagination.empty();
        const totalPages = Math.max(1, Math.ceil(filteredRows.length / rowsPerPage));

        // Botón Anterior
        const $prev = $('<li>').addClass('page-item ' + (currentPage === 1 ? 'disabled' : ''));
        $('<a>').addClass('page-link').attr('href', '#').text('Anterior').on('click', function (e) {
            e.preventDefault();
            if (currentPage > 1) { currentPage--; showPage(currentPage); renderPagination(); }
        }).appendTo($prev);
        $pagination.append($prev);

        // Botones de página (mostrar máximo 5 alrededor de la actual)
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, currentPage + 2);

        // Ajuste si hay menos de 5 páginas en total
        if (endPage - startPage < 4) {
            startPage = Math.max(1, endPage - 4);
            endPage = Math.min(totalPages, startPage + 4);
        }

        for (let i = startPage; i <= endPage; i++) {
            const $li = $('<li>').addClass('page-item ' + (i === currentPage ? 'active' : ''));
            $('<a>').addClass('page-link').attr('href', '#').text(i).on('click', function (e) {
                e.preventDefault();
                currentPage = i; showPage(currentPage); renderPagination();
            }).appendTo($li);
            $pagination.append($li);
        }

        // Botón Siguiente
        const $next = $('<li>').addClass('page-item ' + (currentPage === totalPages ? 'disabled' : ''));
        $('<a>').addClass('page-link').attr('href', '#').text('Siguiente').on('click', function (e) {
            e.preventDefault();
            if (currentPage < totalPages) { currentPage++; showPage(currentPage); renderPagination(); }
        }).appendTo($next);
        $pagination.append($next);
    }

    // Inicializar
    showPage(currentPage);
    renderPagination();

    applyFilter();
    $('#agency').on('change', applyFilter);

    $('#winners').on('input', function () {
        if (parseInt($(this).val()) < 1) $(this).val(1);
    });

    $(function () {
        // Asegurarnos de no duplicar manejadores:
        $('#madesi').off('click').on('click', function () {
            const tipoAsociado = $('#tipo_asociado').val().trim();
        const premio = $('#premio').val().trim();

        if (tipoAsociado === "") {
            alert("⚠️ Debes seleccionar un tipo de asociado antes de sortear.");
            $('#tipo_asociado').focus();
            return;
        }

        if (premio === "") {
            alert("⚠️ El premio no está definido para el tipo de asociado seleccionado.");
            return;
        }
            // Tomar filas visibles directamente desde DOM
            const $visibleRows = $('#ticket-table-body .ticket-item:visible');

            if ($visibleRows.length === 0) {
                alert("No hay tickets disponibles para los filtros seleccionados");
                return;
            }

            // Preparar array base de participantes visibles
            const baseCards = [];
            $visibleRows.each(function () {
                const $r = $(this);
                // Usa data-attributes si existen, si no busca en las columnas
                const id = $r.data('id') || $r.attr('data-id') || $r.find('td:eq(0)').text().trim();
                const code = $r.data('code') || $r.attr('data-code') || $r.find('td:eq(1)').text().trim();
                const name = $r.find('td:eq(2)').text().trim() || $r.data('name') || $r.attr('data-name') || 'Sin nombre';
                const agencia = $r.data('agencia') || $r.attr('data-agencia') || $r.find('td:eq(3)').text().trim() || '';

                baseCards.push({ id: String(id), code: String(code), name: String(name), agencia: String(agencia) });
            });

            // Cantidad de ganadores a elegir
            const winnersCount = Math.min(parseInt($('#winners').val()) || 1, 15);

            // Elegir ganadores en base al array base (aleatorio, sin repetidos)
            const indices = baseCards.map((_, idx) => idx);
            // Fisher-Yates shuffle
            for (let i = indices.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [indices[i], indices[j]] = [indices[j], indices[i]];
            }
            const winnerBaseIndices = indices.slice(0, winnersCount);

            // Construir la "pista larga" (repetimos la lista para que parezca girar)
            const repeatCount = 8; // ajusta para más/menos longitud
            let html = '';
            for (let rep = 0; rep < repeatCount; rep++) {
                baseCards.forEach((card, baseIdx) => {
                    // guardamos data para poder identificarlo luego (base-index y repeat)
                    html += `<div class="roulette-card" data-base-index="${baseIdx}" data-repeat="${rep}" data-id="${escapeHtml(card.id)}">
                  <div class="small-name">${escapeHtml(card.name)}</div>
                  <div class="small-code">${escapeHtml(card.code)}</div>
                  <div class="small-agency">${escapeHtml(card.agencia)}</div>
                 </div>`;
                });
            }

            const $container = $('#rouletteContainer');
            $container.stop(true); // parar animaciones previas
            $container.html(html);
            $container.scrollLeft(0);

            // Mostrar modal de animación
            const animationModal = new bootstrap.Modal(document.getElementById('animationModal'));
            animationModal.show();

            // Animación "rápida" (scroll continuo) por un tiempo, luego desacelerar y centrar en el primer ganador
            const fastIntervalMs = 40; // velocidad del desplazamiento
            const stepPx = 60;         // píxeles por tick (velocidad)
            const spinTime = 3000;     // duración de la fase rápida (ms)
            const decelTime = 900;     // tiempo para centrar el ganador (ms)
            let spinTimer = null;

            // inicio del scroll continuo
            spinTimer = setInterval(function () {
                // si llegamos al final, volver al inicio para simular loop infinito
                if ($container.scrollLeft() + $container.innerWidth() >= $container[0].scrollWidth - 10) {
                    $container.scrollLeft(0);
                } else {
                    $container.scrollLeft($container.scrollLeft() + stepPx);
                }
            }, fastIntervalMs);

            // Cuando termine la fase rápida, detener y centrar ganador
            setTimeout(function () {
                clearInterval(spinTimer);

                // Seleccionamos el primer ganador baseIndex (centraremos sobre su última repetición)
                const firstWinnerBaseIdx = winnerBaseIndices[0];
                const targetRepeat = repeatCount - 2; // penúltima repetición para que haya margen; se puede usar repeatCount-1
                let $target = $container.find(`.roulette-card[data-base-index="${firstWinnerBaseIdx}"][data-repeat="${targetRepeat}"]`);

                // Si no encontramos con el repeat elegido, tomar el primero que coincida
                if ($target.length === 0) $target = $container.find(`.roulette-card[data-base-index="${firstWinnerBaseIdx}"]`).first();

                if ($target.length) {
                    // calcular scrollLeft objetivo (centrar el elemento)
                    const cardLeft = $target.position().left + $container.scrollLeft();
                    const scrollTo = Math.max(0, cardLeft - ($container.innerWidth() / 2 - $target.outerWidth() / 2));

                    // animar scroll hacia el target (deceleración)
                    $container.animate({ scrollLeft: scrollTo }, decelTime, 'swing', function () {
                        // destacar la tarjeta ganadora visualmente un momento
                        $container.find('.roulette-card.winner-highlight').removeClass('winner-highlight');
                        $target.addClass('winner-highlight');

                        // Esperar un poco y luego cerrar la ruleta y mostrar modal de ganadores
                        setTimeout(function () {
                            animationModal.hide();

                            // Construir y mostrar el modal de ganadores según los índices elegidos
                            const winnersData = winnerBaseIndices.map(idx => baseCards[idx]);
                            showWinnersModal(winnersData); // función que prepara #winnerModal y lo muestra
                        }, 600);
                    });
                } else {
                    // fallback: no encontramos target -> cerramos e invocamos sorteo normal
                    animationModal.hide();
                    const winnersData = winnerBaseIndices.map(idx => baseCards[idx]);
                    showWinnersModal(winnersData);
                }

            }, spinTime); // fin setTimeout (spinTime)
        }); // fin click handler

        // Función para rellenar y mostrar winnerModal con los datos ya seleccionados
        function showWinnersModal(winnersData) {
            const $winModal = $('#winnerModal');
            const draw_text = $('#draw_text').val() || '';
            $winModal.find('#draw_winner').text(draw_text);

            let listHtml = '';
            winnersData.forEach((w, i) => {
                listHtml += `
        <li class="mb-2">
          <input type="checkbox" class="winner-checkbox" data-id="${escapeHtml(w.id)}" checked>
          <strong>${i + 1}.</strong> ${escapeHtml(w.name)} (${escapeHtml(w.code)}) - ${escapeHtml(w.agencia)}
        </li>
      `;
            });

            $winModal.find('#winner_select_list').html(listHtml);
            $winModal.modal('show');
        }

        // small helper para escapar HTML en valores
        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

    }); // end document ready



    $('#exclude_winners').change(function () {
        if ($(this).is(':checked')) location.replace("./");
        else location.replace("./?include_winners");
    });
});


$('#winners').on('input', function () {
    let val = parseInt($(this).val());
    if (val < 1) $(this).val(1);
    if (val > 15) $(this).val(15);
});


function loadTickets(page = 1) {
    const agency = $('#agency').val();
    const exclude_winners = $('#exclude_winners').is(':checked') ? 1 : 0;

    $.get('draw_ajax.php', { agency, exclude_winners, page }, function (data) {
        const res = JSON.parse(data);
        $('#ticket-table-body').html(res.tickets);
        $('#total-participants').text(res.total_unique);
        $('#visible-participants').text(res.total_records);

        // Mostrar u ocultar el botón "Jugar"
        if (res.total_records > 0) {
            $('#play-buttons').removeClass('d-none');
        } else {
            $('#play-buttons').addClass('d-none');
        }

        // Paginación
        let paginationHtml = '';
        if (res.total_pages > 1) {
            paginationHtml += `<li class="page-item ${res.current_page == 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${res.current_page - 1}">Anterior</a></li>`;
            for (let i = Math.max(1, res.current_page - 2); i <= Math.min(res.total_pages, res.current_page + 2); i++) {
                paginationHtml += `<li class="page-item ${i == res.current_page ? 'active' : ''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
            }
            paginationHtml += `<li class="page-item ${res.current_page == res.total_pages ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${res.current_page + 1}">Siguiente</a></li>`;
        }
        $('#pagination').html(paginationHtml);
        currentPage = res.current_page;
    });
}


// necesita jQuery
$(function () {

    // helper
    function escapeHtml(s) { return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }

    // Estado: si estamos editando guardamos id en #editingId
    function resetFormState() {
        $('#editingId').val('');
        $('#asociadoSubmit').text('➕ Agregar');
        $('#asociadoCancelEdit').hide();
        $('#asociadoForm')[0].reset();
        $('#asociadoMessage').empty();
    }

    // Agregar / Editar (submit del form)
    $('#asociadoForm').on('submit', function (e) {
        e.preventDefault();
        $('#asociadoMessage').empty();

        const id = $('#editingId').val();
        const tipo = $.trim($('#nuevo_tipo_asociado').val());
        const premio = $.trim($('#nuevo_premio').val());

        if (!tipo || !premio) {
            $('#asociadoMessage').html('<div class="alert alert-danger">Completa todos los campos.</div>');
            return;
        }

        const action = id ? 'edit' : 'add';
        const postData = { action: action, tipo_asociado: tipo, premio: premio };
        if (id) postData.id = id;

        $.ajax({
            url: 'asociado_crud.php',
            method: 'POST',
            dataType: 'json',
            data: postData,
            success: function (resp) {
                if (resp.status === 'success') {
                    if (action === 'add') {
                        // agregar fila al inicio de la tabla
                        const newRow = `
              <tr data-id="${resp.id}">
                <td class="text-center">-</td>
                <td class="tipo">${escapeHtml(resp.tipo)}</td>
                <td class="premio">${escapeHtml(resp.premio)}</td>
                <td class="text-center">
                  <button class="btn btn-sm btn-primary edit-btn" data-id="${resp.id}" data-tipo="${escapeHtml(resp.tipo)}" data-premio="${escapeHtml(resp.premio)}">✏️ Editar</button>
                  <button class="btn btn-sm btn-danger delete-btn" data-id="${resp.id}">🗑️ Eliminar</button>
                </td>
              </tr>`;
                        $('#asociadoTableBody').prepend(newRow);

                        // añadir opción al select principal (si existe)
                        if ($('#tipo_asociado').length) {
                            $('#tipo_asociado').append(`<option value="${resp.id}" data-premio="${escapeHtml(resp.premio)}">${escapeHtml(resp.tipo)}</option>`);
                        }

                        $('#asociadoMessage').html('<div class="alert alert-success">Agregado correctamente.</div>');
                        $('#asociadoForm')[0].reset();
                    } else {
                        // editar: actualizar fila existente y option del select
                        const rid = resp.id;
                        const $row = $(`#asociadoTableBody tr[data-id="${rid}"]`);
                        $row.find('.tipo').text(resp.tipo);
                        $row.find('.premio').text(resp.premio);
                        $row.find('.edit-btn').data('tipo', resp.tipo).data('premio', resp.premio);
                        // actualizar select option
                        $(`#tipo_asociado option[value="${rid}"]`).text(resp.tipo).attr('data-premio', resp.premio);
                        $('#asociadoMessage').html('<div class="alert alert-success">Editado correctamente.</div>');
                        resetFormState();
                    }
                    // reajustar numeración de la tabla
                    $('#asociadoTableBody tr').each(function (i) { $(this).find('td:first').text(i + 1); });
                } else {
                    $('#asociadoMessage').html('<div class="alert alert-danger">' + (resp.message || 'Error') + '</div>');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                $('#asociadoMessage').html('<div class="alert alert-danger">Error del servidor</div>');
            }
        });
    });

    // Click editar: cargar datos en el formulario y cambiar a modo editar
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        const tipo = $(this).data('tipo');
        const premio = $(this).data('premio');

        $('#editingId').val(id);
        $('#nuevo_tipo_asociado').val(tipo);
        $('#nuevo_premio').val(premio);
        $('#asociadoSubmit').text('✏️ Guardar cambios');
        $('#asociadoCancelEdit').show();
        $('#asociadoMessage').empty();
        // focus
        $('#nuevo_tipo_asociado').focus();
    });

    // Cancelar edición
    $('#asociadoCancelEdit').on('click', function () {
        resetFormState();
    });

    // Eliminar
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        if (!confirm('¿Eliminar este tipo de asociado y premio?')) return;

        $.ajax({
            url: 'asociado_crud.php',
            method: 'POST',
            dataType: 'json',
            data: { action: 'delete', id: id },
            success: function (resp) {
                if (resp.status === 'success') {
                    // quitar fila y opcion select
                    $(`#asociadoTableBody tr[data-id="${id}"]`).remove();
                    $(`#tipo_asociado option[value="${id}"]`).remove();
                    // reajustar numeración
                    $('#asociadoTableBody tr').each(function (i) { $(this).find('td:first').text(i + 1); });
                } else {
                    alert(resp.message || 'Error al eliminar');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                alert('Error del servidor al eliminar');
            }
        });
    });

    // Cuando cierras el modal, resetear formulario
    $('#asociadoModal').on('hidden.bs.modal', function () {
        resetFormState();
    });

});


$(document).ready(function () {
    // Cuando se cambia el tipo de asociado
    $('#tipo_asociado').on('change', function () {
        // Obtener el texto del atributo data-premio
        let premio = $(this).find(':selected').data('premio') || '';
        // Mostrarlo en el input de premio
        $('#premio').val(premio);
    });
});
