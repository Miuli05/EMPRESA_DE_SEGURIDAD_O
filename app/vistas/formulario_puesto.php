<?php
require_once __DIR__ . '/../controladores/ControladorPuestos.php';

$controlador = new ControladorPuestos();
$mensaje = '';
$error = '';
$encontrado = null;
$busqueda = false;
$puestos = [];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $_POST['nombre'] ?? '';
        $ubicacion = $_POST['ubicacion'] ?? '';
        $supervisorId = (int) ($_POST['supervisor_id'] ?? 0);

        $controlador->registrarPuesto($nombre, $ubicacion, $supervisorId);
        $mensaje = 'Puesto registrado correctamente.';
    }

    if (isset($_GET['buscar_id']) && $_GET['buscar_id'] !== '') {
        $busqueda = true;
        $encontrado = $controlador->buscarPorId((int) $_GET['buscar_id']);
    }

    $puestos = $controlador->listar();
} catch (InvalidArgumentException $e) {
    $error = $e->getMessage();
} catch (PDOException $e) {
    $error = 'Error al consultar MySQL. Revise la conexión y los datos del supervisor.';
}

function mostrarPuesto($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Puestos</title>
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
    <h1>Módulo de Puestos de Vigilancia</h1>
    <p><a href="../../index.php?modulo=puestos">Regresar al sistema</a></p>

    <?php if ($mensaje !== ''): ?><p class="mensaje"><?= mostrarPuesto($mensaje) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="error"><?= mostrarPuesto($error) ?></p><?php endif; ?>

    <section>
        <h2>Registrar puesto</h2>
        <form method="post">
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" required maxlength="120">
            <label for="ubicacion">Ubicación</label>
            <input id="ubicacion" name="ubicacion" required maxlength="250">
            <label for="supervisor_id">ID del supervisor</label>
            <input id="supervisor_id" type="number" name="supervisor_id" min="1" required>
            <div><button type="submit">Registrar puesto</button></div>
        </form>
    </section>

    <section>
        <h2>Buscar puesto por ID</h2>
        <form method="get">
            <input type="number" name="buscar_id" min="1" required placeholder="ID del puesto">
            <button type="submit">Buscar</button>
        </form>
        <?php if ($busqueda && $encontrado): ?>
            <p>Encontrado: <?= mostrarPuesto($encontrado['nombre']) ?> — <?= mostrarPuesto($encontrado['ubicacion']) ?></p>
        <?php elseif ($busqueda && $error === ''): ?>
            <p>No se encontró el puesto.</p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Listado de puestos</h2>
        <table>
            <tr><th>ID</th><th>Nombre</th><th>Ubicación</th><th>Supervisor</th><th>Activo</th></tr>
            <?php foreach ($puestos as $fila): ?>
                <tr>
                    <td><?= mostrarPuesto($fila['id']) ?></td>
                    <td><?= mostrarPuesto($fila['nombre']) ?></td>
                    <td><?= mostrarPuesto($fila['ubicacion']) ?></td>
                    <td><?= mostrarPuesto($fila['supervisor_id']) ?></td>
                    <td><?= mostrarPuesto($fila['activo']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$puestos): ?><tr><td colspan="5">Sin registros.</td></tr><?php endif; ?>
        </table>
    </section>
</body>
</html>
