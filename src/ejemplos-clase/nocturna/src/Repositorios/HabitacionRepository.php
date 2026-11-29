<?php

    /**
     * Acceso a las habitaciones almacenadas en la base de datos.
     * @author Antonio José Sánchez Bujaldón
     */

    namespace  Nocturna\Repositorios ;
    
    use Nocturna\Config\Database ;
    use Nocturna\Modelos\Habitacion ;

    class HabitacionRepository
    {

        private \PDO $pdo ;

        /**
         */
        public function __construct()
        {
            $this->pdo = Database::conexion() ;
        }
        
        /**
         * Recupera todas las habitaciones de la base de datos
         * @return array
         */
        public function getAll(): array
        {            
            $resultado = $this->pdo->query("SELECT * FROM habitacion ;") ;
            return $resultado->fetchAll(\PDO::FETCH_CLASS, Habitacion::class) ;
        }

        /**
         * Borramos una habitación de la base de datos
         * @param integer $id
         * @return void
         */
        public function delete(int $id)
        {
            # Creamos la plantilla de la sentencia SQL con los marcadores/etiquetas necesarios
            $sql = "DELETE FROM habitacion WHERE idHabitacion = :id ;" ;

            # preparamos la sentencia SQL y obtenemos un objeto de tipo PDOStatement
            $smtp = $this->pdo->prepare($sql) ;

            $smtp->bindValue(":id", $id, \PDO::PARAM_INT) ;
            $smtp->execute() ;
            #$smtp->execute([ ":id" => $id ]) ;
            
        }



    }