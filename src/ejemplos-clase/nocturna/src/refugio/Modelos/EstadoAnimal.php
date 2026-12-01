<?php

    namespace Refugio\Modelos;

    enum EstadoAnimal:string{

        case DISPONIBLE = "Disponible";
        case EN_ACOGIDA = "En acogida";
        case ADOPTADO = "Adoptado";

        public function color(): string
        {
            if ($this == self::DISPONIBLE):
                return "success";
            elseif ($this == self::EN_ACOGIDA):
                return "warning";
            else:
                return "secondary";
            endif;
        }

    }