<?php
require_once __DIR__ . '/../modelos/Puesto.php';

class ControladorPuestos
{
    public function listar(): array
    {
        $puesto = new Puesto();
        return $puesto->listar();
    }

    public function buscarPorId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Ingrese un ID válido.');
        }

        $puesto = new Puesto();
        return $puesto->buscarPorId($id);
    }

    
    public function registrarPuesto(
    string $nombre,
    string $ubicacion,
    int $supervisorId
    ): int {
    $nombre = trim($nombre);
    $ubicacion = trim($ubicacion);

    if ($nombre === '') {
    throw new InvalidArgumentException(
        'Ingrese el nombre del puesto.'
    );
}

    if ($ubicacion === '') {
    throw new InvalidArgumentException(
        'Ingrese la ubicación del puesto.'
    );
}

    if ($supervisorId <= 0) {
        throw new InvalidArgumentException(
            'Seleccione un supervisor válido.'
        );
    }

    if (preg_match('/[\x00-\x1F\x7F]/', $nombre . $ubicacion)) {
        throw new InvalidArgumentException(
            'Los datos no pueden contener caracteres de control.'
        );
    }

    $puesto = new Puesto();
    return $puesto->registrar($nombre, $ubicacion, $supervisorId);
}

}
