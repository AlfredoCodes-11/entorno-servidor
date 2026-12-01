<?php

namespace Refugio\Factorias;

use DateTimeImmutable;
use InvalidArgumentException;
use Refugio\Modelos\Solicitud;
use Refugio\Modelos\EstadoSolicitud;

abstract class SolicitudFactory
{
    public static function crear(array $fila): Solicitud
    {
        $animal = AnimalFactory::crear([
            "id"            => $fila["animal_id"],
            "nombre"        => $fila["animal_nombre"],
            "especie"       => $fila["animal_especie"],
            "raza"          => $fila["animal_raza"],
            "edad"          => $fila["animal_edad"],
            "fecha_ingreso" => $fila["animal_fecha_ingreso"],
            "estado"        => $fila["animal_estado"],
        ]);

        $adoptante = AdoptanteFactory::crear([
            "id"        => $fila["adoptante_id"],
            "nombre"    => $fila["adoptante_nombre"],
            "apellidos" => $fila["adoptante_apellidos"],
            "telefono"  => $fila["adoptante_telefono"],
            "email"     => $fila["adoptante_email"],
        ]);

        $estado = EstadoSolicitud::tryFrom((string) $fila["estado"]);

        if ($estado === null):
            throw new InvalidArgumentException("El estado de la solicitud no es válido.");
        endif;

        return new Solicitud(
            $animal,
            $adoptante,
            new DateTimeImmutable($fila["fecha"]),
            $estado,
            (int) $fila["id"]
        );
    }
}