<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /rifa/login");
    exit;
}

include_once("db-connect.php");
include_once("auth.php");

// Totales generales
$totalTickets   = $conn->query("SELECT COUNT(*) as total FROM tickets")->fetch_assoc()['total'] ?? 0;
$totalWinners   = $conn->query("SELECT COUNT(*) as total FROM winners")->fetch_assoc()['total'] ?? 0;
$totalUsers     = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] ?? 0;

// Ganadores por agencia (para gráfico de barras)
$agenciasData = [];
$agenciasQry = $conn->query("SELECT t.agencia, COUNT(*) as total 
                             FROM winners w 
                             INNER JOIN tickets t ON w.ticket_id = t.id 
                             GROUP BY t.agencia 
                             ORDER BY total DESC");
while ($row = $agenciasQry->fetch_assoc()) {
    $agenciasData[] = $row;
}

// Participantes por día (para gráfico de líneas)
$dailyData = [];
$dailyQry = $conn->query("SELECT DATE(created_at) as fecha, COUNT(*) as total 
                          FROM tickets 
                          GROUP BY DATE(created_at) 
                          ORDER BY fecha ASC");
while ($row = $dailyQry->fetch_assoc()) {
    $dailyData[] = $row;
}

// Últimos 10 ganadores
$ultimosGanadores = [];
$sql = "
    SELECT
        w.id,
        COALESCE(t.code, CAST(t.id AS CHAR)) AS numero_ticket,
        t.name AS nombre_participante,
        COALESCE(w.agencia, t.agencia) AS agencia,
        w.created_at
    FROM winners w
    INNER JOIN tickets t ON w.ticket_id = t.id
    ORDER BY w.created_at DESC
    LIMIT 10
";

$ultimosQry = $conn->query($sql);

$ultimosGanadores = [];
while ($row = $ultimosQry->fetch_assoc()) {
    $ultimosGanadores[] = $row;
}


if (!$ultimosQry) {
    // Mostrar el error solo en desarrollo; quita esto en producción
    echo '<div class="alert alert-danger">Error en consulta últimos ganadores: ' . htmlspecialchars($conn->error) . '</div>';
} else {
    while ($row = $ultimosQry->fetch_assoc()) {
        $ultimosGanadores[] = $row;
    }
}


$conn->close();
?>

<div class="container-fluid py-4">
  <h2 class="text-light text-center mb-4">📊 Dashboard de Sorteos</h2>

  <!-- Tarjetas de resumen -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="card text-center shadow border-0 h-100">
        <div class="card-body bg-primary text-white rounded-3">
          <h3><?= $totalTickets ?></h3>
          <p class="mb-0">Participantes</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center shadow border-0 h-100">
        <div class="card-body bg-success text-white rounded-3">
          <h3><?= $totalWinners ?></h3>
          <p class="mb-0">Ganadores</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center shadow border-0 h-100">
        <div class="card-body bg-warning text-dark rounded-3">
          <h3><?= $totalUsers ?></h3>
          <p class="mb-0">Usuarios Registrados</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Gráficas -->
  <div class="row g-4">
    <!-- Gráfico de barras -->
    <div class="col-lg-6">
      <div class="card shadow border-0">
        <div class="card-body">
          <h5 class="card-title text-center mb-3">🏢 Ganadores por Agencia</h5>
          <canvas id="winnersByAgencyChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Gráfico de líneas -->
    <div class="col-lg-6">
      <div class="card shadow border-0">
        <div class="card-body">
          <h5 class="card-title text-center mb-3">📅 Participantes Registrados por Día</h5>
          <canvas id="participantsOverTimeChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Últimos Ganadores -->
<div class="row mt-5">
  <div class="col-12">
    <div class="card shadow border-0">
      <div class="card-body">
        <h5 class="card-title text-center mb-4">🏆 Últimos 10 Ganadores</h5>

        <?php if (count($ultimosGanadores) > 0): ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Identificación</th>
                <th>Nombre</th>
                <th>Agencia</th>
                <th>Fecha de Registro</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ultimosGanadores as $index => $g): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($g['numero_ticket']) ?></td>
                <td><?= htmlspecialchars($g['nombre_participante']) ?></td>
                <td><?= htmlspecialchars($g['agencia']) ?></td>
                <td><?= date("d/m/Y H:i", strtotime($g['created_at'])) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
          <p class="text-center text-muted mb-0">No hay ganadores registrados aún.</p>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>


<script>
// Datos para gráfica de ganadores por agencia
const agencyLabels = <?= json_encode(array_column($agenciasData, 'agencia')) ?>;
const agencyValues = <?= json_encode(array_column($agenciasData, 'total')) ?>;

new Chart(document.getElementById('winnersByAgencyChart'), {
    type: 'bar',
    data: {
        labels: agencyLabels,
        datasets: [{
            label: 'Ganadores',
            data: agencyValues,
            backgroundColor: 'rgba(255, 193, 7, 0.8)',
            borderColor: 'rgba(255, 193, 7, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});

// Datos para gráfica de participantes por día
const dailyLabels = <?= json_encode(array_column($dailyData, 'fecha')) ?>;
const dailyValues = <?= json_encode(array_column($dailyData, 'total')) ?>;

new Chart(document.getElementById('participantsOverTimeChart'), {
    type: 'line',
    data: {
        labels: dailyLabels,
        datasets: [{
            label: 'Participantes por Día',
            data: dailyValues,
            fill: false,
            borderColor: 'rgba(75, 192, 192, 1)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>
