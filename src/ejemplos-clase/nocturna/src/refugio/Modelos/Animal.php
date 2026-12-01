<?php

    namespace Refugio\Modelos;

use DateTimeImmutable;
use InvalidArgumentException;

    class Animal {

        public private(set) ?int $id = null;
        public string $nombre {
            set{
                if (trim($value) == ""):
                    throw new InvalidArgumentException("El nombre del animal no puede estar vacio.");
                endif;

                $this->nombre = $value;
            }
        }

        public string $especie{
            set{
                if (trim($value) == ""):
                    throw new InvalidArgumentException("La especie del animal no puede estar vacio.");
                endif;

                $this->especie = $value;
            }
        }

        public ?string $raza;
        public int $edad{
            set{
                if($value < 0):
                    throw new InvalidArgumentException("La edad no puede ser neagtiva.");
                endif;
                $this->edad = $value;
            }
        }
        public readonly DateTimeImmutable $fechaIngreso;
        public private(set) EstadoAnimal $estado;
        public bool $adoptable {
            get => $this->estado === EstadoAnimal::DISPONIBLE;
        }


        public function __construct(string $nombre, string $especie, ?string $raza, int $edad, DateTimeImmutable $fechaIngreso, EstadoAnimal $estado = EstadoAnimal::DISPONIBLE, ?int $id = null){
            
            $this->nombre = $nombre;
            $this->especie = $especie;
            $this->raza = $raza;
            $this->edad = $edad;
            $this->fechaIngreso = $fechaIngreso;
            $this->estado = $estado;
            $this->id = $id;     

        }

        public function cambiarAcogida():bool{

            $resultado = false;
            
            if($this->estado === EstadoAnimal::DISPONIBLE):
                $this->estado = EstadoAnimal::EN_ACOGIDA;
                $resultado =true;
            elseif($this->estado === EstadoAnimal::EN_ACOGIDA):
                $this->estado = EstadoAnimal::DISPONIBLE;
                $resultado = true;
            endif;

            return $resultado;

        }


        public function adoptar():void{
            $this->estado = EstadoAnimal::ADOPTADO;
        }

    }