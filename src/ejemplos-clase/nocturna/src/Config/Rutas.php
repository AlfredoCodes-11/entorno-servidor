<?php

    /**
     * Tabla de rutas de la aplicación.
     * @author Antonio José Sánchez Bujaldón
     */

    use Nocturna\Controladores\HabitacionController ;

    # tabla de rutas
    const RUTAS = [

        # definimos las rutas para las habitaciones
        "habitacion-indice" => [HabitacionController::class, "indice"],
        "habitacion-borrar" => [HabitacionController::class, "borrar"] ,
    ] ;