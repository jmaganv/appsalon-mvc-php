<?php

namespace Controllers;

use Model\Servicio;
use MVC\Router;

class ServicioController{
    

    public static function index(Router $router){
        isAdmin();        
        //** Obtenemos todos los registros */
        $servicios = Servicio::all();
        
        $router->render('servicios/index',[
            'nombre' => $_SESSION['nombre'],
            'servicios' => $servicios

        ]);
    }
    
    public static function crear(Router $router){
        isAdmin();
        //** Inicializamos los datos de servicio */
        $servicio = new Servicio;
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            
            //** El objeto que tenemos en memoria ($servicio), se sincroniza con los datos del POST */
            $servicio->sincronizar($_POST); 
            $alertas = $servicio->validar();
            
            if(empty($alertas)){
                $servicio->guardar();
                header('location: /servicios');
            }
        }

        $router->render('servicios/crear',[
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
    
        ]);

    }

    public static function actualizar(Router $router){
        
        isAdmin();
        //$id = is_numeric($_GET['id']);
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        
        if($id === false || $id <= 0){
            header('location: /servicios');
        }

        $servicio = Servicio::find('id', $id);
        $alertas = [];
        
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $servicio->sincronizar($_POST);

            $alertas = $servicio->validar();

            if(empty($alertas)){
                $servicio->guardar();
                header('location: /servicios');
            }
            
            
        }
        
        $router->render('servicios/actualizar',[
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas

        ]);

    }
    
    public static function eliminar(Router $router){

        isAdmin();

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'];
            $servicio = Servicio::find('id', $id);
            $servicio->eliminar('id');

            header('location: /servicios');
        
        }

    }

}