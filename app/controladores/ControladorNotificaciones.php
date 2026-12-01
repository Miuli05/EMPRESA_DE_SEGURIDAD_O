<?php
require_once __DIR__ . '/../modelos/Notificacion.php';

class ControladorNotificaciones
{
    public function listar(): array
    {
        $notificacion = new Notificacion();
        return $notificacion->listar();
    }

    public function buscarPorId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Ingrese un ID válido.');
        }

        $notificacion = new Notificacion();
        return $notificacion->buscarPorId($id);
    }

    public function listarPendientes(int $destinatarioId): array
    {
        if ($destinatarioId <= 0) {
            throw new InvalidArgumentException('Ingrese un ID de destinatario válido.');
        }

        $notificacion = new Notificacion();
        return $notificacion->listarPendientes($destinatarioId);
    }

    public function marcarLeida(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Ingrese un ID válido.');
        }

        $notificacion = new Notificacion();
        return $notificacion->marcarLeida($id);
    }



public function contarPendientes(int $destinatarioId): int
{
    if ($destinatarioId <= 0) {
        throw new InvalidArgumentException(
            'Ingrese un destinatario válido.'
        );
    }

    $notificacion = new Notificacion();
    return $notificacion->contarPendientes($destinatarioId);
}

}
