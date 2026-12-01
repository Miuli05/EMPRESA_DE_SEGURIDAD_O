<?php

require_once __DIR__ . '/../modelos/Turno.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha_inicio_raw = trim($_POST['fecha_inicio'] ?? '');
    $fecha_fin_raw = trim($_POST['fecha_fin'] ?? '');
    $puesto_id = isset($_POST['puesto_id']) ? (int)$_POST['puesto_id'] : 0;

    try {
        if ($fecha_inicio_raw === '' || $fecha_fin_raw === '' || $puesto_id <= 0) {
            throw new InvalidArgumentException("Todos los campos del turno son obligatorios.");
        }

        $inicio = str_replace('T', ' ', $fecha_inicio_raw) . ':00';
        $fin = str_replace('T', ' ', $fecha_fin_raw) . ':00';

        $turno = new Turno();
        $turno->registrar($puesto_id, $inicio, $fin);

        header("Location: ../vistas/formulario_turno.php?mensaje=registrado");
        exit();
    } catch (Throwable $e) {
        $error = urlencode($e->getMessage());
        header("Location: ../vistas/formulario_turno.php?error=" . $error);
        exit();
    }
}