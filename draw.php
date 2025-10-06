<?php


// Validar sesión
if (!isset($_SESSION['user_id']) && !isset($_COOKIE['user_id'])) {
    header("Location: /rifa/login");
    exit;
}


include_once("db-connect.php");
include_once("auth.php");
$conn->set_charset("utf8mb4");

// Número de sorteo
$draw_qry = $conn->query("SELECT * FROM `winners` ORDER BY ABS(`draw`) DESC LIMIT 1");
$draw = 1;
if ($draw_qry->num_rows) {
    $draw = $draw_qry->fetch_assoc()['draw'] + 1;
}

function ordinal($int = 1)
{
    $last_digit = substr($int, -1, 1);
    switch ($last_digit) {
        case 1:
            return $int . "st";
        case 2:
            return $int . "nd";
        case 3:
            return $int . "rd";
        default:
            return $int . "th";
    }
}

$draw_text = ordinal($draw) . " Intento";

// Agencias
$agencias_qry = $conn->query("SELECT DISTINCT agencia FROM tickets_oportunidades ORDER BY agencia ASC");
?>


<style>
    body {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        font-family: 'Segoe UI', sans-serif;
    }
    .card {
        border-radius: 1rem !important;
        overflow: hidden;
    }
    .card-header {
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        font-weight: bold;
        letter-spacing: .5px;
        border: none;
    }
    .card-header.bg-dark {
        background: linear-gradient(135deg, #212529, #343a40) !important;
    }
    .btn-warning {
        background: linear-gradient(135deg, #ffc107, #ff9800);
        border: none;
        transition: all .3s ease-in-out;
    }
    .btn-warning:hover {
        background: linear-gradient(135deg, #ff9800, #f57c00);
        transform: scale(1.05);
    }
    .badge {
        border-radius: 50rem !important;
        font-weight: 600;
    }
    table thead {
        background: linear-gradient(135deg, #212529, #343a40);
        color: #fff;
    }
    table tbody tr:hover {
        background-color: rgba(255, 193, 7, 0.15);
        transition: 0.2s;
    }
    #raffle-draw h2 {
        color: #ffc107;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    #raffle-draw p {
        font-size: 1rem;
        color: #ddd;
    }
</style>

<div class="container-fluid py-5">

    <div id="raffle-draw" class="w-100">

        <input type="hidden" id="rdraw" value="<?= $draw ?>">
        <input type="hidden" id="draw_text" value="<?= $draw_text ?>">

        <!-- Título -->
        <div class="text-center mb-5">
            <h2 class="display-4">
                <i class="fa-solid fa-star me-2 text-light"></i> <?= $draw_text ?>
            </h2>
            <p class="fst-italic">Configure los filtros antes de iniciar el sorteo</p>
        </div>

        <!-- Card de filtros -->
        <div class="card shadow-lg border-0 mb-5">
            <div class="card-header bg-dark text-white">
                <i class="fa-solid fa-filter me-2"></i> Filtros del sorteo
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Agencia -->
                    <div class="col-md-6">
                        <label for="agency" class="form-label fw-semibold">Agencia</label>
                        <select id="agency" class="form-select shadow-sm">
                            <option value="" selected>Todas</option>
                            <?php while ($ag = $agencias_qry->fetch_assoc()): ?>
                                <option value="<?= $ag['agencia'] ?>"><?= $ag['agencia'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <!-- Número de Ganadores -->
                    <div class="col-md-6">
                        <label for="winners" class="form-label fw-semibold">Número de Ganadores 
                            <small class="text-muted">(Máx 15)</small>
                        </label>
                        <input type="number" id="winners" class="form-control shadow-sm" value="1" min="1" max="15">
                    </div>
                    <!-- Tipo de Asociado -->
                    <div class="col-md-6">
                        <label for="tipo_asociado" class="form-label fw-semibold">Tipo de Asociado</label>
                        <select id="tipo_asociado" class="form-select shadow-sm">
                            <option value="" selected>Seleccione...</option>
                            <?php
                            $asociados_qry = $conn->query("SELECT * FROM asociado_premio ORDER BY tipo_asociado ASC");
                            while ($as = $asociados_qry->fetch_assoc()):
                            ?>
                                <option value="<?= $as['id'] ?>" data-premio="<?= $as['premio'] ?>">
                                    <?= $as['tipo_asociado'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <!-- Premio -->
                    <div class="col-md-6">
                        <label for="premio" class="form-label fw-semibold">Premio</label>
                        <input type="text" id="premio" class="form-control shadow-sm bg-light" readonly>
                    </div>
                </div>
            </div>
        </div>

        <!-- Excluir ganadores -->
        <div class="form-check form-switch mb-4 text-light">
            <input class="form-check-input" type="checkbox" role="switch" id="exclude_winners" checked>
            <label class="form-check-label fw-semibold" for="exclude_winners">
                Excluir ganadores anteriores
            </label>
        </div>

        <!-- Botón de sorteo -->
        <div class="text-center mb-5 d-none" id="play-buttons">
            <button class="btn btn-lg btn-warning shadow-lg px-5 rounded-pill fw-bold" type="button" id="madesi">
                <i class="fa-solid fa-trophy me-2"></i> ¡Iniciar Sorteo!
            </button>
        </div>

        <!-- Totales -->
        <div class="text-center text-white mb-4">
            <span class="badge bg-success fs-6 px-3 py-2 shadow">
                Participantes: <span id="total-participants">0</span>
            </span>
            <span class="badge bg-info fs-6 px-3 py-2 shadow ms-2">
                Registros: <span id="visible-participants">0</span>
            </span>
        </div>

        <!-- Tabla -->
        <div class="card shadow-lg border-0">
            <div class="card-header text-white">
                <i class="fa-solid fa-users me-2"></i> Lista de Oportunidades
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>#</th>
                            <th>Identificación</th>
                            <th>Nombre</th>
                            <th>Agencia</th>
                        </tr>
                    </thead>
                    <tbody id="ticket-table-body" class="text-center">
                        <!-- AJAX -->
                    </tbody>
                </table>
            </div>
            <!-- Paginación -->
            <div class="card-footer bg-light">
                <nav>
                    <ul class="pagination justify-content-center mb-0" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Modales -->
<?php include_once("modals.php"); ?>
<?php $conn->close(); ?>


