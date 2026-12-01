<?php
require_once __DIR__ . '/../modelos/Turno.php';
require_once __DIR__ . '/../modelos/Asignacion.php';

$turnoModel = new Turno();
$asignacionModel = new Asignacion();

$turnosDisponibles = $turnoModel->listar();
$asignaciones = $asignacionModel->listar();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Asignacion de Vigilantes</title>
</head>
<body>
    <h2>Asignar Vigilante a Turnos</h2>

    <?php if(isset($_GET['mensaje']) && $_GET['mensaje'] == 'asignado'): ?>
        <p style="color: green;"><b>Vigilante asignado al turno.</b></p>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <p style="color: red;"><b>Error:</b> <?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <form action="../controladores/ControladorAsignaciones.php" method="POST">
        <label>Fecha de Asignacion:</label>
        <input type="date" name="fecha_asignacion" required><br><br>

        <label>Seleccionar Turno:</label>
        <select name="turno_id" required>
            <option value="">Seleccione un turno</option>
            <?php if($turnosDisponibles): ?>
                <?php foreach($turnosDisponibles as $turno): ?>
                    <option value="<?php echo htmlspecialchars($turno['id']); ?>">
                        <?php echo "Turno ID: " . htmlspecialchars($turno['id']) . " | Inicio: " . htmlspecialchars($turno['fecha_inicio']) . " | Fin: " . htmlspecialchars($turno['fecha_fin']); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select><br><br>

        <label>ID del Vigilante:</label>
        <input type="number" name="vigilante_id" placeholder="Ej: 1" required><br><br>

        <input type="submit" value="Registrar Asignacion">
    </form>

    <hr>

    <h3>Datos de Asignaciones</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID Asignación</th>
            <th>Fecha de Asignacion</th>
            <th>ID Turno</th>
            <th>ID Vigilante</th>
        </tr>
        <?php if(!empty($asignaciones)): ?>
            <?php foreach($asignaciones as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['fecha_asignacion']); ?></td>
                    <td><?php echo htmlspecialchars($row['turno_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['vigilante_id']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No hay Asignaciones registradas.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>