<?php

    /**
     * Controlador del listado de habitaciones.
     * @author Antonio José Sánchez Bujaldón
     */

    namespace Nocturna\Controladores ;

    use Nocturna\Repositorios\HabitacionRepository ;
    use Nocturna\Modelos\Estado ;

    class HabitacionController extends BaseController
    {
        /**
         * @return void
         */
        public function indice(): void
        {
            $habitacionRepository = new HabitacionRepository ;
            $habitaciones = $habitacionRepository->getAll() ;

            $this->render("lista-habitaciones.html.twig", [ 
                    "habitaciones" => $habitaciones, 
             ]) ;
        }

        public function borrar(int $id): void
        {            
            $habitacionRepository = new HabitacionRepository ;        
            $habitacionRepository->delete($id) ;
            header("location: /") ;
        }
    }