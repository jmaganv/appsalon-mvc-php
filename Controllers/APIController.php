<?php

namespace Controllers;

use Model\Cita;
use Model\Servicio;
use Model\CitaServicio;

class APIController{

    public static function index(){
        $servicios = Servicio::all();
        echo json_encode($servicios);
    }

    public static function guardar(){    
        //** Almacena la Cita y devuelve el id en resultado */
        $cita = new Cita($_POST);
        $resultado = $cita->guardar();
        $idCita = $resultado['id'];

        //** Almacena los servicios con el ID de la Cita */
        //** Almacena las Citas y los Servicios elegidos en la vista y capturados por el formdata (datos en js)*/
        $idServicios = explode(",", $_POST['servicios']);
        foreach($idServicios as $idServicio){
            $args = [
                'citaid' => $idCita,
                'servicioid' => $idServicio 
            ];
            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();
        }

        //** Retornamos una respuesta */
       // $respuesta = [
        //    'resultado' => $resultado
        //];
        //echo json_encode($respuesta); //** json asociativo equivale a un objeto en JS */
        echo json_encode(['resultado' => $resultado]); //** json asociativo equivale a un objeto en JS */
    }

    public static function eliminar(){
                
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $citaServicio = CitaServicio::find('citaid', $_POST['id']); //** columna del where y su valor */
            if($citaServicio) {
                $citaServicio->eliminar('citaid'); //** Columna del where para eliminar */
            }

            $cita = Cita::find('id', $_POST['id']); //** columna del where y su valor */
            if($cita) {
                $cita->eliminar('id');//** Columna del where para eliminar */
            }

            //** Redireccionar a la misma pagina de donde estabamos */
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
    }


}



