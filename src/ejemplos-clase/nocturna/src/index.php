<?php

    /**
     * Punto de entrada de la aplicación. Actúa como controlador frontal.
     * @author Antonio José Sánchez Bujaldón
     */

    # El índice (es el punto de entrada a nuestra aplicacion web) se comporta
    # dentro del modelo MVC como controlador frontal.

    require __DIR__ . "/vendor/autoload.php" ;
    require_once __DIR__ . "/Config/Rutas.php" ;

    # recuperamos el controlador y la acción a realizar    
    $accion      = $_GET["accion"]??"habitacion-indice" ;

    # recuperamos el resto de parámetros
    $parametros = array_filter( $_GET, fn($clave) => strtolower($clave) != "accion" , ARRAY_FILTER_USE_KEY ) ;
        
    # recuperamos el controlador y el nombre del método a ejecutar
    $control = RUTAS[$accion] ?? null ;

    # si no hemos econtrado la acción y/o el controlador, enviamos código de error,
    # mostramos mensaje y detenemos la aplicación.
    if ($control === null):
        http_response_code(404) ; 
        exit("Página no encontrada") ;
    endif ;

    # desempaquetamos el controlador y el método desde el array
    [$clase, $metodo] = $control ;

    # instanciar la clase controladora
    $controlador = new $clase ;

    # llamamos al método del controlador
    $controlador->$metodo(...$parametros) ;
    