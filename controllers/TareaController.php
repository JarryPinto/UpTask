<?php

namespace Controllers;

use Model\Proyecto;
use Model\Tarea;

class TareaController {

    public static function index() {  //Como es una API no requerimos las vistas
        
        $proyectoId = $_GET['url'];

        if(!$proyectoId) header('Location: /dashboard');

        $proyecto = Proyecto::where('url', $proyectoId);

        session_start();
        if(!$proyecto || $proyecto->usuarioId !== $_SESSION['id']) header('Location: /404'); //Para saber si es la persona que lo creo

        $tareas = Tarea::belongsTo('proyectoId', $proyecto->id); //Se trae todos los registros que perteneces a un id en especifico

        echo json_encode(['tareas' => $tareas]);
    }

    public static function crear() {  //Como es una API no requerimos las vistas
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            session_start();
            //debuguear($_SESSION);

            $proyectoId = $_POST['proyectoId'];
            //validamos que el proyecto exista
            $proyecto = Proyecto::where('url', $proyectoId);
            
            if (!$proyecto || $proyecto->usuarioId !== $_SESSION['id']) { //Si no existe la persona o si la persona que inicio sesion es diferente al propietario 
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un Error al agregar la tarea'
                ];
                echo json_encode($respuesta);
                return;
            }
            
            //Instanciamos y creamos la tarea
            $tarea = new Tarea($_POST);
            $tarea->proyectoId = $proyecto->id; //Para tomar la llave primaria de proyecto y ponerla en foranea en tarea
            $resultado = $tarea->guardar();
            $respuesta = [
                'tipo' => 'exito',
                'mensaje' => 'Tarea Creada Correctamente',
                'id' => $resultado['id'],
                'proyectoId' => $proyecto->id
            ];
            echo json_encode($respuesta);

        }
    }

    public static function actualizar() {
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //validamos que el proyecto exista
            $proyectoId = $_POST['proyectoId'];
            $proyecto =Proyecto::where('url', $proyectoId);

            session_start();

            if (!$proyecto || $proyecto->usuarioId !== $_SESSION['id']) { //Si no existe la persona o si la persona que inicio sesion es diferente al propietario 
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un Error al actualizar la tarea'
                ];
                echo json_encode($respuesta);
                return;
            }

            //Instanciamos y creamos la tarea
            $tarea = new Tarea($_POST);
            $tarea->proyectoId = $proyecto->id;

            $resultado = $tarea->guardar(); 
            if ($resultado) {
                $respuesta = [
                    'tipo' => 'exito',
                    'id' => $tarea->id,
                    'proyectoId' => $proyecto->id,
                    'mensaje' => 'Actualizado Correctamente'
                ];
                echo json_encode(['respuesta' => $respuesta]);
            }
        }
    }

    public static function eliminar() {
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            //validamos que el proyecto exista
            $proyectoId = $_POST['proyectoId'];
            $proyecto =Proyecto::where('url', $proyectoId);

            session_start();

            if (!$proyecto || $proyecto->usuarioId !== $_SESSION['id']) { //Si no existe la persona o si la persona que inicio sesion es diferente al propietario 
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un Error al eliminar la tarea'
                ];
                echo json_encode($respuesta);
                return;
            }

            //Instanciamos y creamos la tarea
            $tarea = new Tarea($_POST);
            $resultado = $tarea->eliminar();

            $resultado = [
                'resultado' => $resultado,
                'mensaje' => 'Eliminado Correctamente',
                'tipo' => 'exito'
            ];
                
            
            echo json_encode($resultado);
        }
    }
}