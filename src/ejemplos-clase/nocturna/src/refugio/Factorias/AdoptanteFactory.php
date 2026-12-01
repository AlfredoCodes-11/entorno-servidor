<?php


namespace Refugio\Factorias;

use Refugio\Modelos\Adoptante;

abstract class AdoptanteFactory{

    public static function crear(array $fila):Adoptante{

        return new Adoptante(
            (string) $fila["nombre"],
            (string) $fila["apellidos"],
            (string) $fila["telefono"],
            (string) $fila["email"],
            (int) $fila["id"]
        );

    }

}