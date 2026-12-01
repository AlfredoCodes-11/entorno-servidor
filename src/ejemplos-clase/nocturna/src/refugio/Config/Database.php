<?php

    namespace Refugio\Config;

    class Database {

        private static ?Database $instancia = null;
        private \PDO $conexion;


        private function __construct()
        {
            try {
                $dsn = "mysql:host=db;dbname=refugio;charset=utf8";

                $this->conexion = new \PDO($dsn, "root", "root");
            } catch(\PDOException $pdoe){
                throw new \RuntimeException("Error al conectar a la base de datos.");
            }
            
        }

        private function __clone()
        {
        }

        public static function obtenerInstancia():Database{
            if(self::$instancia === null) self::$instancia = new self();
            return self::$instancia;
        }

        public function obtenerConexion():\PDO{

            return $this->conexion;

        }


    }