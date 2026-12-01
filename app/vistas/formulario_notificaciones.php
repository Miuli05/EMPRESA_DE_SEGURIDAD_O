<?php
require_once __DIR__ . '/../controladores/ControladorNotificaciones.php';

$controlador = new ControladorNotificaciones();
$mensaje = '';
$error = '';
$notificaciones = [];
$titulo = 'Listado de notificaciones';
$cantidadPendientes = null;
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['notificacion_id'] ?? 0);
        $actualizada = $controlador->marcarLeida($id);
        $mensaje = $actualizada ? 'Notificación marcada como leída.' : 'La notificación no existe o ya estaba leída.';
    }

    if (isset($_GET['buscar_id']) && $_GET['buscar_id'] !== '') {
        $dato = $controlador->buscarPorId((int) $_GET['buscar_id']);
        $notificaciones = $dato ? [$dato] : [];
        $titulo = 'Resultado de búsqueda';
    
} elseif (isset($_GET['destinatario_id']) && $_GET['destinatario_id'] !== '') {
    $destinatarioId = (int) $_GET['destinatario_id'];

    $notificaciones = $controlador->listarPendientes($destinatarioId);
    $cantidadPendientes = $controlador->contarPendientes($destinatarioId);

    $titulo = 'Notificaciones pendientes';

    } else {
        $notificaciones = $controlador->listar();
    }
} catch (InvalidArgumentException $e) {
    $error = $e->getMessage();
} catch (PDOException $e) {
    $error = 'Error de conexión o consulta a la base de datos.';
}

function mostrarNotificacion($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Notificaciones</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 35px; color: #222; }
        section { margin-bottom: 28px; }
        label { display: block; margin: 10px 0 4px; }
        input { padding: 8px; max-width: 350px; width: 100%; }
        button { padding: 9px 15px; margin-top: 10px; cursor: pointer; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        th { background: #eee; }
        .mensaje { color: green; } .error { color: #a00; }
    </style>
</head>
<body>
    <h1>Módulo de Notificaciones</h1>
    <p><a href="../../index.php?modulo=notificaciones">Regresar al sistema</a></p>

    <?php if ($mensaje !== ''): ?><p class="mensaje"><?= mostrarNotificacion($mensaje) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="error"><?= mostrarNotificacion($error) ?></p><?php endif; ?>

    <section>
        <h2>Buscar notificación por ID</h2>
        <form method="get">
            <input type="number" name="buscar_id" min="1" required placeholder="ID de notificación">
            <button type="submit">Buscar</button>
        </form>
    </section>

    <section>
        <h2>Consultar notificaciones pendientes</h2>
        <form method="get">
            <input type="number" name="destinatario_id" min="1" required placeholder="ID del destinatario">
            <button type="submit">Ver pendientes</button>
        </form>
    </section>

    <section>
        <h2>Marcar notificación como leída</h2>

        <form method="post">
            <label for="notificacion_id">ID de notificación</label>
            <input id="notificacion_id" type="number" name="notificacion_id" min="1" required>
            <div><button type="submit">Marcar como leída</button></div>
        </form>
    </section>

    <section>
        
<section>
    <h2><?= mostrarNotificacion($titulo) ?></h2>

    <?php if ($cantidadPendientes !== null): ?>
        <p>
            Cantidad de notificaciones pendientes:
            <strong><?= mostrarNotificacion($cantidadPendientes) ?></strong>
        </p>
    <?php endif; ?>

    <p><a href="formulario_notificaciones.php">Mostrar todas</a></p>
        <table>
            <tr><th>ID</th><th>Turno</th><th>Destinatario</th><th>Fecha</th><th>Leída (0/1)</th></tr>
            <?php foreach ($notificaciones as $fila): ?>
                <tr>
                    <td><?= mostrarNotificacion($fila['id']) ?></td>
                    <td><?= mostrarNotificacion($fila['turno_id']) ?></td>
                    <td><?= mostrarNotificacion($fila['destinatario_id']) ?></td>
                    <td><?= mostrarNotificacion($fila['fecha_hora']) ?></td>
                    <td><?= mostrarNotificacion($fila['leida']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$notificaciones): ?><tr><td colspan="5">Sin registros para esta consulta.</td></tr><?php endif; ?>
        </table>
    </section>
</body>
</html>
