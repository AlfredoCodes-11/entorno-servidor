<?php

namespace Refugio\Repositorios;

use Refugio\Config\Database;
use Refugio\Factorias\AnimalFactory;
use Refugio\Modelos\EstadoAnimal;
use Refugio\Modelos\Animal;

class AnimalRepository{

    private \PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::obtenerInstancia()->obtenerConexion();
    }


    public function obtenerTodos(string $especie = "", ?EstadoAnimal $estado = null):array{

        if($especie != "" && $estado !== null):
            $sql = $this->conexion->prepare("SELECT * FROM animal WHERE especie = :especie AND estado = :estado ORDER BY nombre;");
            $sql->bindValue(":especie", $especie, \PDO::PARAM_STR);
            $sql->bindValue(":estado", $estado->value, \PDO::PARAM_STR);
        elseif($especie != ""):
            $sql = $this->conexion->prepare("SELECT * FROM animal WHERE especie = :especie ORDER BY nombre;");
            $sql->bindValue(":especie", $especie, \PDO::PARAM_STR);
        elseif($estado !== null):
            $sql = $this->conexion->prepare("SELECT * FROM animal WHERE estado = :estado ORDER BY nombre;");
            $sql->bindValue(":estado", $estado->value, \PDO::PARAM_STR);
        else:
            $sql = $this->conexion->prepare("SELECT * FROM animal ORDER BY nombre;");
        endif;

        $sql->execute();

        $animales = [];

        foreach($sql->fetchAll(\PDO::FETCH_ASSOC) as $fila):
            $animales[] = AnimalFactory::crear($fila);
        endforeach;

        return $animales;

    }

    public function obtenerEspecies(): array
    {
        $resultado = $this->conexion->query("SELECT DISTINCT especie FROM animal ORDER BY especie ;");

        return $resultado->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function buscar(int $id): ?Animal
    {
        $sentencia = $this->conexion->prepare("SELECT * FROM animal WHERE id = :id ;");
        $sentencia->bindValue(":id", $id, \PDO::PARAM_INT);
        $sentencia->execute();

        $fila = $sentencia->fetch(\PDO::FETCH_ASSOC);

        return ($fila === false) ? null : AnimalFactory::crear($fila);
    }

    public function obtenerDisponibles(): array
    {
        return $this->obtenerTodos("", EstadoAnimal::DISPONIBLE);
    }

    public function insertar(Animal $animal): void
    {
        $sentencia = $this->conexion->prepare(
            "INSERT INTO animal (nombre, especie, raza, edad, fecha_ingreso, estado) " .
            "VALUES (:nombre, :especie, :raza, :edad, :fecha_ingreso, :estado) ;"
        );
        $sentencia->bindValue(":nombre", $animal->nombre, \PDO::PARAM_STR);
        $sentencia->bindValue(":especie", $animal->especie, \PDO::PARAM_STR);
        $sentencia->bindValue(":raza", $animal->raza, $animal->raza === null ? \PDO::PARAM_NULL : \PDO::PARAM_STR);
        $sentencia->bindValue(":edad", $animal->edad, \PDO::PARAM_INT);
        $sentencia->bindValue(":fecha_ingreso", $animal->fechaIngreso->format("Y-m-d"), \PDO::PARAM_STR);
        $sentencia->bindValue(":estado", $animal->estado->value, \PDO::PARAM_STR);
        $sentencia->execute();
    }

    public function actualizarEstado(Animal $animal): void
    {
        $sentencia = $this->conexion->prepare("UPDATE animal SET estado = :estado WHERE id = :id ;");
        $sentencia->bindValue(":estado", $animal->estado->value, \PDO::PARAM_STR);
        $sentencia->bindValue(":id", $animal->id, \PDO::PARAM_INT);
        $sentencia->execute();
    }

    public function contarPorEstado(EstadoAnimal $estado): int
    {
        $sentencia = $this->conexion->prepare("SELECT COUNT(*) FROM animal WHERE estado = :estado ;");
        $sentencia->bindValue(":estado", $estado->value, \PDO::PARAM_STR);
        $sentencia->execute();

        return (int) $sentencia->fetchColumn();
    }

}