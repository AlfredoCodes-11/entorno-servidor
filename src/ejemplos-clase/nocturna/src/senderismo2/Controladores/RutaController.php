<?php


    namespace Senderismo\Controladores;

    use Senderismo\Modelos\Ruta;


    class RutaController extends BaseController{

        public function indice():void{
            
            $rutas = Ruta::todas();
            
            $this->render("listado-rutas.html.twig",[
                "rutas" => $rutas,
                "dificultad" => "",
            ]);
        }

        public function filtrar(string $dificultad = ""): void{

            if ($dificultad == "baja" || $dificultad == "media" || $dificultad == "alta"):
                $rutas = Ruta::filtraDificultad($dificultad) ;
            else:
                $rutas      = Ruta::todas() ;
                $dificultad = "" ;
            endif ;

            $this->render("listado-rutas.html.twig", [
                "rutas"      => $rutas,
                "dificultad" => $dificultad,
            ]) ;

        }

        public function ver(string $id = ""):void{
            $idValido = filter_var($id, FILTER_VALIDATE_INT);

            $ruta = ($idValido === false) ? null : Ruta::consultar($idValido);

            if ($ruta === null):
                http_response_code(404);
            endif;

            $this->render("detalle-ruta.html.twig", [
                "ruta" => $ruta,
            ]);
        }

    }


?>