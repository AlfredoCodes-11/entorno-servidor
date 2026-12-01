<?php

namespace Refugio\Repositorios;

use Refugio\Config\Database;
use Refugio\Factorias\AdoptanteFactory;
use Refugio\Modelos\Adoptante;

class AdoptanteRepository
{
    private \PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::obtenerInstancia()->obtenerConexion();
    }

    public function obtenerTodos(): array
    {
        $resultado = $this->conexion->query("SELECT * FROM adoptante ORDER BY apellidos, nombre ;");

        $adoptantes = [];

        foreach ($resultado->fetchAll(\PDO::FETCH_ASSOC) as $fila):
            $adoptantes[] = AdoptanteFactory::crear($fila);
        endforeach;

        return $adoptantes;
    }

    public function buscar(int $id): ?Adoptante
    {
        $sentencia = $this->conexion->prepare("SELECT * FROM adoptante WHERE id = :id ;");
        $sentencia->bindValue(":id", $id, \PDO::PARAM_INT);
        $sentencia->execute();

        $fila = $sentencia->fetch(\PDO::FETCH_ASSOC);

        return ($fila === false) ? null : AdoptanteFactory::crear($fila);
    }
}