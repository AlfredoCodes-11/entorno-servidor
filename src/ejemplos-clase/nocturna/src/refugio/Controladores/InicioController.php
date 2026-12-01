<?php

namespace Refugio\Controladores;

use Refugio\Modelos\EstadoAnimal;
use Refugio\Repositorios\AnimalRepository;
use Refugio\Repositorios\SolicitudRepository;

class InicioController extends BaseController
{
    public function indice(): void
    {
        $animales    = new AnimalRepository();
        $solicitudes = new SolicitudRepository();

        $this->render("inicio.html.twig", [
            "disponibles" => $animales->contarPorEstado(EstadoAnimal::DISPONIBLE),
            "enAcogida"   => $animales->contarPorEstado(EstadoAnimal::EN_ACOGIDA),
            "adoptados"   => $animales->contarPorEstado(EstadoAnimal::ADOPTADO),
            "pendientes"  => $solicitudes->contarPendientes(),
        ]);
    }
}