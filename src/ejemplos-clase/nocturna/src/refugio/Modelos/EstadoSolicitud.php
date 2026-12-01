<?php


    namespace Refugio\Modelos;

    enum EstadoSolicitud:string{

        case PENDIENTE = "Pendiente";
        case ACEPTADA = "Aceptada";
        case RECHAZADA = "Rechazada";

         public function color(): string
        {
            if ($this == self::PENDIENTE):
                return "warning";
            elseif ($this == self::ACEPTADA):
                return "success";
            else:
                return "danger";
            endif;
        }

    }