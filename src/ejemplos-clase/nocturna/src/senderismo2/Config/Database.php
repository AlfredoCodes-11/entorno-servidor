<?php

    namespace Senderismo\Config;

    class Database {


        private \PDO $pdo;
        private static ?Database $instacia = null;

        private function __construct(){
            try {
                # Data Source Name
                # Comprende una serie de propiedades y valores que dependen del
                # motor de bases de datos que vayamos a utilizar (mysql, pgsql, 
                # sqli, ...).
                $dsn = "mysql:host=db;dbname=senderismo;charset=utf8"  ;

                # Establecemos la conexión con la base de datos creando un objeto PDO
                $this->pdo = new \PDO( $dsn, "root", "root") ;

            } catch(\PDOException $pdoe) {
                throw new \RuntimeException("**ERROR: No se pudo establecer una conexión con la base de datos.") ;
            }
        }

        private function __clone(){}


        public static function conexion(): \PDO{

            if (self::$instacia == null) self::$instacia = new self();
            return self::$instacia->pdo;

        }


    }


?>