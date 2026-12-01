<?php
require_once __DIR__ . '/../modelos/Seguimiento.php';

$seguimiento = new Seguimiento();
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $incidenciaId = (int) ($_POST['incidencia_id'] ?? 0);
        $supervisorId = (int) ($_POST['supervisor_id'] ?? 0);
        $comentario = trim($_POST['comentario'] ?? '');

        if ($incidenciaId <= 0 || $supervisorId <= 0 || $comentario === '') {
            throw new InvalidArgumentException('Complete todos los campos.');
        }

        $seguimiento->registrar($incidenciaId, $supervisorId, $comentario);
        $mensaje = 'Seguimiento registrado correctamente.';

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$registros = $seguimiento->listar();

function escapar($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seguimientos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 35px; }
        input, textarea { display: block; margin: 8px 0 15px; padding: 8px; width: 350px; max-width: 100%; }
        button { padding: 10px 18px; cursor: pointer; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #bbb; padding: 8px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Registro de Seguimientos</h1>

    <p><a href="../../index.php?modulo=seguimientos">Regresar al sistema</a></p>

    <?php if ($mensaje !== ''): ?>
        <p style="color: green;"><?= escapar($mensaje) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= escapar($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>ID de incidencia</label>
        <input type="number" name="incidencia_id" min="1" required>

        <label>ID del supervisor</label>
        <input type="number" name="supervisor_id" min="1" required>

        <label>Comentario</label>
        <textarea name="comentario" required></textarea>

        <button type="submit">Registrar seguimiento</button>
    </form>

    <h2>Listado de seguimientos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Incidencia</th>
            <th>Supervisor</th>
            <th>Comentario</th>
            <th>Fecha</th>
        </tr>

        <?php foreach ($registros as $fila): ?>
            <tr>
                <td><?= escapar($fila['id']) ?></td>
                <td><?= escapar($fila['incidencia_id']) ?></td>
                <td><?= escapar($fila['supervisor_id']) ?></td>
                <td><?= escapar($fila['comentario']) ?></td>
                <td><?= escapar($fila['fecha_hora']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
