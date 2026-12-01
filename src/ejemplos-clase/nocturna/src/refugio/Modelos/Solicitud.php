<?php


    namespace Refugio\Modelos;

    use DateTimeImmutable;

    class Solicitud{

        public private(set) ?int $id;
        public readonly Animal $animal;
        public readonly Adoptante $adoptante;
        public readonly DateTimeImmutable $fecha;
        public private(set) EstadoSolicitud $estado;


        public function __construct(Animal $animal, Adoptante $adoptante, DateTimeImmutable $fecha, EstadoSolicitud $estado = EstadoSolicitud::PENDIENTE, ?int $id = null)
        {
            $this->animal = $animal;
            $this->adoptante = $adoptante;
            $this->fecha = $fecha;
            $this->estado = $estado;
            $this->id = $id;
        }

        public function aceptar():bool{
            $resultado = false;
            if($this->estado === EstadoSolicitud::PENDIENTE && $this->animal->adoptable):
                $this->estado = EstadoSolicitud::ACEPTADA;
                $this->animal->adoptar();
                $resultado = true;
            endif;
            
            return $resultado;

        }

        public function rechazar():bool{
            $resultado = false;
            if($this->estado === EstadoSolicitud::PENDIENTE):
                $this->estado = EstadoSolicitud::RECHAZADA;
                $resultado = true;
            endif;
            
            return $resultado;

        } 

    }