<?php

    /**
     * Habitación del hotel.
     * @author Antonio José Sánchez Bujaldón
     */

    namespace Nocturna\Modelos ;

    use Nocturna\Modelos\Estado ;
    
    class Habitacion {

        public readonly int $idHabitacion ;
        public readonly int $numero ;
        public private(set) string $nombre ;                 
        public Estado $estado = Estado::DISPONIBLE {
            set(Estado|int $value) {
                $this->estado = is_int($value)?Estado::from($value):$value ;                                
            }
        } 

        // private int $idHabitacion ;

        // private int $estado ;

        /**
         * @var integer
         */
        public int $capacidad {

            get => $this->capacidad ;
            set {

                if ($value < 1):
                    throw new \InvalidArgumentException("La habitación debe tener como mínimo un huésped.") ;
                else:
                    $this->capacidad = $value ;
                endif ;

            }

        }

        /**
         * @var float
         */
        public float $precio {

            get => $this->precio ;
            set {
                if ($value < 0):
                    throw new \InvalidArgumentException("El precio por noche no puede ser negativo.") ;
                else :
                    $this->precio = $value ;
                endif ;
            }
        }    

        // public function estado() 
        // { ESTILO + ESTADO
            
        // }
                

        /**
         * Constructor vacío para solventar el problema de creación del objeto desde 
         * la base de datos.
         */
        public function __construct() 
        {                     
        }

        /**
         * @param integer $numero
         * @return void
         */
        public function setNumero(int $numero): void
        {
            $this->numero = $numero ;
        }

        /**
         * @param string $nombre
         * @return void
         */
        public function setNombre(string $nombre): void
        {
            $this->nombre = $nombre ;
        }

        /**
         * @return float
         */
        public function calcularImporte(int $noches): float 
        {
            if ($noches < 1)
                throw new \InvalidArgumentException("La estancia debe ser de al menos una noche.") ;
            
            # Calculamos el precio (sin iva) si el número de noches es correcto
            return $this->precio * $noches ;
        }

        /**        
         * @return String
         */
        public function __toString() : string 
        {
            # Definimos por defecto el estado/estilo para una habitación disponible
            $estado = "Disponible" ;
            $estilo = "bg-success" ;

            # Si está ocupada cambiamos el estado y estilo
            if ($this->estado == Estado::OCUPADA):
                $estado = "Ocupada" ;
                $estilo = "bg-danger" ;
            endif ;

            return "<div class=\"card\" style=\"width:32rem; background-color: #eee;    \">" .
                   "<div class=\"card-body\">" .
                   "<h2>Habitación {$this->numero} - {$this->nombre}</h2>" .
                   "<p><strong>Precio por noche</strong>: {$this->precio}€" .
                   "<p><strong>Capacidad</strong>: {$this->capacidad} huéspedes" .
                   "<p><strong>Estado</strong>: <span class=\"badge $estilo\">$estado</span>" .
                   "</div>" .
                   "</div>" ;

        }
        
        

    }