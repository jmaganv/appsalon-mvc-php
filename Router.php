<?php

namespace MVC;

class Router{

    public $getRoutes= [];
    public $postRoutes = [];

    public function get($url, $fn){
        $this->getRoutes[$url] = $fn;
        //debuguear($this->getRoutes[$url]);
    }
    
    public function post($url, $fn){
        $this->postRoutes[$url] = $fn;
        //debuguear($this->postRoutes[$url]);
    }

    public function comprobarRutas(){

        session_start();

        $auth = $_SESSION['login'] ?? null;

        //** Arreglo de rutas protegidas */
        //** esto tiene que ser igual a la url actual */
        $rutas_protegidas = ['/admin'];
        
        //** Elimina los query string (?), solo las pag internas tienen REQUEST_URI*/
        $urlActual = strtok($_SERVER['REQUEST_URI'], '?') ?? '/';
        //$urlActual = $_SERVER['PATH_INFO'] ?? '/';
        
        $metodo = $_SERVER['REQUEST_METHOD'];
        
        if($metodo === 'GET'){
            //debuguear($this);
            $fn = $this->getRoutes[$urlActual] ?? null; 
        }else{
            //debuguear($this);
            $fn = $this->postRoutes[$urlActual] ?? null;
        }

        //** Proteger las rutas */
        //** Permite revisar un elemento en un arreglo */
        if(in_array($urlActual, $rutas_protegidas) && !$auth){
            header('location: /');            
        }
        
        //debuguear($fn);
        if($fn){
            //** La URL existe y hay una funcion asociada */
            //** Le pasamos todas las rutas GET y/o POST con $this */
            call_user_func($fn, $this); // parametros: funcion php ( clase y metodo(index), ruta(endpoint) )

        }else{

            echo "Pagina No Encontrada o 404";

        }
        
    }

    //** Muestra una Vista o Renderizar */
    public function render($view, $datos=[]){

        foreach($datos as $key => $value){
            $$key = $value; //** $$key es una variable de variable
                            //** $$key = va a mostrar los datos con el nombre de la variable */
                            //** pero va a mostrar los valores */
        }
        
        ob_start(); //**Inicia almacenamiento de datos en memoria del servidor

        include __DIR__ . "/views/$view.php"; //** admin, viene del controlador y se almacena en memoria */

        $contenido = ob_get_clean(); //** se limpia el buffer de memoria del servidor
                                    //** esta variable se almacena en memoria y 
                                    //** la vista (admin) se almacena en esta variable de 
                                    //** contenido y luego, $contenido es pasada al layout.php */

        include __DIR__ . "/views/layout.php"; //** esta vista se almacena en memoria */

    }

}