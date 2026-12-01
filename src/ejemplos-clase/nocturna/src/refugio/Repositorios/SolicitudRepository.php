<?php

namespace Refugio\Repositorios;

use Refugio\Config\Database;
use Refugio\Factorias\SolicitudFactory;
use Refugio\Modelos\EstadoSolicitud;
use Refugio\Modelos\Solicitud;

class SolicitudRepository
{
    private \PDO $conexion;

    private const string CONSULTA =
        "SELECT s.id, s.fecha, s.estado, " .
        "a.id AS animal_id, a.nombre AS animal_nombre, a.especie AS animal_especie, " .
        "a.raza AS animal_raza, a.edad AS animal_edad, " .
        "a.fecha_ingreso AS animal_fecha_ingreso, a.estado AS animal_estado, " .
        "d.id AS adoptante_id, d.nombre AS adoptante_nombre, d.apellidos AS adoptante_apellidos, " .
        "d.telefono AS adoptante_telefono, d.email AS adoptante_email " .
        "FROM solicitud s " .
        "INNER JOIN animal a ON s.animal_id = a.id " .
        "INNER JOIN adoptante d ON s.adoptante_id = d.id ";

    public function __construct()
    {
        $this->conexion = Database::obtenerInstancia()->obtenerConexion();
    }

    private function obtenerPorEstado(EstadoSolicitud $estado, string $orden): array
    {
        $sentencia = $this->conexion->prepare(self::CONSULTA . "WHERE s.estado = :estado ORDER BY " . $orden . " ;");
        $sentencia->bindValue(":estado", $estado->value, \PDO::PARAM_STR);
        $sentencia->execute();

        $solicitudes = [];

        foreach ($sentencia->fetchAll(\PDO::FETCH_ASSOC) as $fila):
            $solicitudes[] = SolicitudFactory::crear($fila);
        endforeach;

        return $solicitudes;
    }

    public function obtenerPendientes(): array
    {
        return $this->obtenerPorEstado(EstadoSolicitud::PENDIENTE, "s.fecha, s.id");
    }

    public function obtenerHistorial(): array
    {
        return $this->obtenerPorEstado(EstadoSolicitud::ACEPTADA, "s.fecha DESC, s.id DESC");
    }

    public function buscar(int $id): ?Solicitud
    {
        $sentencia = $this->conexion->prepare(self::CONSULTA . "WHERE s.id = :id ;");
        $sentencia->bindValue(":id", $id, \PDO::PARAM_INT);
        $sentencia->execute();

        $fila = $sentencia->fetch(\PDO::FETCH_ASSOC);

        return ($fila === false) ? null : SolicitudFactory::crear($fila);
    }

    public function existePendiente(int $animalId, int $adoptanteId): bool
    {
        $sentencia = $this->conexion->prepare(
            "SELECT COUNT(*) FROM solicitud " .
            "WHERE animal_id = :animal AND adoptante_id = :adoptante AND estado = :estado ;"
        );
        $sentencia->bindValue(":animal", $animalId, \PDO::PARAM_INT);
        $sentencia->bindValue(":adoptante", $adoptanteId, \PDO::PARAM_INT);
        $sentencia->bindValue(":estado", EstadoSolicitud::PENDIENTE->value, \PDO::PARAM_STR);
        $sentencia->execute();

        return (int) $sentencia->fetchColumn() > 0;
    }

    public function insertar(Solicitud $solicitud): void
    {
        $sentencia = $this->conexion->prepare(
            "INSERT INTO solicitud (animal_id, adoptante_id, fecha, estado) " .
            "VALUES (:animal, :adoptante, :fecha, :estado) ;"
        );
        $sentencia->bindValue(":animal", $solicitud->animal->id, \PDO::PARAM_INT);
        $sentencia->bindValue(":adoptante", $solicitud->adoptante->id, \PDO::PARAM_INT);
        $sentencia->bindValue(":fecha", $solicitud->fecha->format("Y-m-d"), \PDO::PARAM_STR);
        $sentencia->bindValue(":estado", $solicitud->estado->value, \PDO::PARAM_STR);
        $sentencia->execute();
    }

    public function aceptar(Solicitud $solicitud): void
    {
        $this->conexion->beginTransaction();

        try {
            $sentencia = $this->conexion->prepare("UPDATE solicitud SET estado = :estado WHERE id = :id ;");
            $sentencia->bindValue(":estado", $solicitud->estado->value, \PDO::PARAM_STR);
            $sentencia->bindValue(":id", $solicitud->id, \PDO::PARAM_INT);
            $sentencia->execute();

            $sentencia = $this->conexion->prepare("UPDATE animal SET estado = :estado WHERE id = :id ;");
            $sentencia->bindValue(":estado", $solicitud->animal->estado->value, \PDO::PARAM_STR);
            $sentencia->bindValue(":id", $solicitud->animal->id, \PDO::PARAM_INT);
            $sentencia->execute();

            $sentencia = $this->conexion->prepare(
                "UPDATE solicitud SET estado = :rechazada " .
                "WHERE animal_id = :animal AND estado = :pendiente AND id <> :id ;"
            );
            $sentencia->bindValue(":rechazada", EstadoSolicitud::RECHAZADA->value, \PDO::PARAM_STR);
            $sentencia->bindValue(":pendiente", EstadoSolicitud::PENDIENTE->value, \PDO::PARAM_STR);
            $sentencia->bindValue(":animal", $solicitud->animal->id, \PDO::PARAM_INT);
            $sentencia->bindValue(":id", $solicitud->id, \PDO::PARAM_INT);
            $sentencia->execute();

            $this->conexion->commit();

        } catch (\PDOException $pdoe) {
            $this->conexion->rollBack();
            throw $pdoe;
        }
    }

    public function rechazar(Solicitud $solicitud): void
    {
        $sentencia = $this->conexion->prepare("UPDATE solicitud SET estado = :estado WHERE id = :id ;");
        $sentencia->bindValue(":estado", $solicitud->estado->value, \PDO::PARAM_STR);
        $sentencia->bindValue(":id", $solicitud->id, \PDO::PARAM_INT);
        $sentencia->execute();
    }

    public function contarPendientes(): int
    {
        $sentencia = $this->conexion->prepare("SELECT COUNT(*) FROM solicitud WHERE estado = :estado ;");
        $sentencia->bindValue(":estado", EstadoSolicitud::PENDIENTE->value, \PDO::PARAM_STR);
        $sentencia->execute();

        return (int) $sentencia->fetchColumn();
    }
}