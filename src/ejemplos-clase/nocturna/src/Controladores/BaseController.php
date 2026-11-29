<?php

    /**
     * Controlador base. Prepara Twig para renderizar las vistas.
     * @author Antonio José Sánchez Bujaldón
     */

    namespace Nocturna\Controladores ;

    use \Twig\Environment ;
    use \Twig\Loader\FilesystemLoader ;

    abstract class BaseController
    {
        private Environment $twig ;        

        /**
         *   <html 
         */
        public function __construct() 
        {
            require_once __DIR__ . "/../vendor/autoload.php" ;

            $loader     = new FilesystemLoader(__DIR__ . "/../Vistas") ;
            $this->twig = new Environment($loader, [ "autoescape" => "html", "strict_variables" => true ]) ;

        }

        /**
         * @param string $plantilla
         * @param array $datos
         * @return void
         */
        public function render(string $plantilla, array $datos = []): void
        {
            echo $this->twig->render($plantilla, $datos) ;
        }

    }