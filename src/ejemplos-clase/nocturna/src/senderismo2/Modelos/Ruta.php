<?php

    namespace Senderismo\Modelos ;
    use Senderismo\Config\Database ;

    class Ruta {

        public readonly int $idRuta ;
        public readonly string $nombre ;
        public readonly string $localidad ;
        public readonly float $distancia ;
        public readonly int $desnivel ;
        public readonly string $dificultad ;


        public static function todas(): array{

            $resultado = Database::conexion()->query("SELECT * FROM ruta ORDER BY nombre;");

            return $resultado->fetchAll(\PDO::FETCH_CLASS, self::class);

        }

        public static function filtraDificultad(string $dificultad): array{

            $sentencia = Database::conexion()->prepare("SELECT * FROM ruta WHERE dificultad = :dificultad ORDER BY nombre;");
            $sentencia->bindValue(":dificultad", $dificultad, \PDO::PARAM_STR);

            $sentencia->execute();

            return $sentencia->fetchAll(\PDO::FETCH_CLASS,self::class);


        }


        public static function consultar(int $id): ?Ruta{

            $sentencia = Database::conexion()->prepare("SELECT * FROM ruta WHERE idRuta = :id;");
            $sentencia->bindValue(":id", $id, \PDO::PARAM_INT);
            $sentencia->execute();

            $ruta = $sentencia->fetchObject(self::class);

            return $ruta ?: null;

        }

        

    }


?>