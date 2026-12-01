<?php


    namespace Refugio\Modelos;

use InvalidArgumentException;

    class Adoptante{

        public private(set) ?int $id;
        public string $nombre{
            set{
                if(trim($value) == ""):
                    throw new InvalidArgumentException("El nombre del adoptante no puede ir vacio");
                endif;

                $this->nombre = $value;
            }
        }
        public string $apellidos{
            set{
                if(trim($value) == ""):
                    throw new InvalidArgumentException("Los apellidos del adoptante no pueden ir vacios");
                endif;

                $this->apellidos = $value;
            }
        }
        public string $telefono{
            set{
                if(trim($value) == ""):
                    throw new InvalidArgumentException("El teléfono del adoptante no puede ir vacio");
                endif;

                $this->telefono = $value;
            }
        }

        public string $email {
            set {
                $email = trim($value);

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false):
                    throw new InvalidArgumentException("El email no tiene un formato válido.");
                endif;

                $this->email = $email;
            }
        }

        public string $nombreCompleto {
            get => $this->nombre . " " . $this->apellidos;
        }

        public function __construct(string $nombre, string $apellidos, string $telefono, string $email, ?int $id = null)
        {
            $this->nombre = $nombre;
            $this->apellidos = $apellidos;
            $this->telefono = $telefono;
            $this->email = $email;
            $this->id = $id;
        }

    }