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

    public function registrarPuesto(string $nombre, string $ubicacion, int $supervisorId): int
    {
        $nombre = trim($nombre);
        $ubicacion = trim($ubicacion);

        if ($nombre === '' || $ubicacion === '' || $supervisorId <= 0) {
            throw new InvalidArgumentException('Complete correctamente los datos del puesto.');
        }

        $puesto = new Puesto();
        return $puesto->registrar($nombre, $ubicacion, $supervisorId);
    }
}
