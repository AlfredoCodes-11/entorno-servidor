<?php

    /**
     * Construye una habitación a partir de los datos recibidos.
     * @author Antonio José Sánchez Bujaldón
     */

    namespace Nocturna\Factorias ;

    use Nocturna\Modelos\Habitacion;

    abstract class HabitacionFactory
    {
        /**
         * @param array $datos
         * @return Habitacion
         */
        public static function crear(array $datos): Habitacion
        {
            $habitacion = new Habitacion ;
            $habitacion->setNumero( (int) $datos["numero"] ) ;
            $habitacion->setNombre( $datos["nombre"] ) ;
            $habitacion->capacidad = (int) $datos["capacidad"] ;
            $habitacion->precio = (float) $datos["precio"] ;            

            return $habitacion ;
        }

    }