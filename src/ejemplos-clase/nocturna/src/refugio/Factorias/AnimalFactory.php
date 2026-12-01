<?php


    namespace Refugio\Factorias;

use DateTimeImmutable;
use InvalidArgumentException;
use Refugio\Modelos\Animal;
use Refugio\Modelos\EstadoAnimal;

    abstract class AnimalFactory{

        public static function crear(array $fila):Animal{

             $estado = EstadoAnimal::tryFrom((string) $fila["estado"]);

            if ($estado === null):
                throw new InvalidArgumentException("El estado del animal no es válido.");
            endif;

            return new Animal(
                (string) $fila["nombre"],
                (string) $fila["especie"],
                $fila["raza"],
                (int) $fila["edad"],
                new DateTimeImmutable($fila["fecha_ingreso"]),
                $estado,
                (int) $fila["id"]
            );


        }

    }