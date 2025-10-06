<?php

// Incluir la conexión a la base de datos
include_once("db-connect.php");
include_once("auth.php");
// Consulta para obtener los participantes
$query = "SELECT * FROM `tickets` ORDER BY `name` ASC";
$result = $conn->query($query);
?>

<table class="table table-striped table-hover table-bordered">
    <colgroup>
        <col width="5%">
        <col width="10%">
        <col width="30%">
        <col width="10%">
        <col width="5%">
        <col width="5%">
    </colgroup>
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
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            $i = 1;
            while ($row = $result->fetch_assoc()) {
        ?>
                <tr>
                    <th class="text-center"><?= $i++ ?></th>
                    <td><?= htmlspecialchars($row['code']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['agencia']) ?></td>
                    <td><?= htmlspecialchars($row['oportunidades']) ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-danger rounded-0 btn-sm edit_ticket" data-id="<?= $row['id'] ?>" type="button"><i class="fa-solid fa-edit"></i></button>
                            <button class="btn btn-outline-danger rounded-0 btn-sm delete_ticket" data-id="<?= $row['id'] ?>" type="button"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
            <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="4" class="text-center">No hay participantes disponibles.</td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<?php
// Cerrar la conexión a la base de datos
$conn->close();
?>