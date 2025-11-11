<?php

namespace Controllers;

use Model\Proyecto;
use Model\Usuario;
use MVC\Router;

class DashboardController {

    public static function index(Router $router) {

        session_start(); //Vuelve a arrancar la sesion para tomar la informacion que esta en la sesion del loginController
        isAuth(); //Para saber si ya inicio sesion

        //Traemos todos los proyectos del usuario en especifico
        $proyectos = Proyecto::belongsTo('usuarioId', $_SESSION['id']);
        
        //Renderizamos la vista(Mostramos la vista)
        $router->render('dashboard/index', [
            'titulo' => 'Proyectos',
            'proyectos' => $proyectos
        ]);
    }

    public static function crear_proyecto(Router $router) {

        session_start();
        isAuth();
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $proyecto = new Proyecto($_POST); //Se instancia con el POST con toda la informacion que ya se tiene

            //Validacion
            $alertas = $proyecto->validarProyecto();
            if (empty($alertas)) {

                //Generamos una URL única
                $proyecto->url = md5(uniqid()); //Va a estar generando un valor unico(uniqid) y lo va a hashear(md5)

                $proyecto->usuarioId = $_SESSION['id']; //Almacenamos el usuario creador del proyecto

                $proyecto->guardar();  //Guardamos el proyecto

                header('Location: /proyecto?url=' . $proyecto->url); //Redireccionamos al usuario
                
            }
        }
        
        //Renderizamos la vista(Mostramos la vista)
        $router->render('dashboard/crear-proyecto', [
            'titulo' => 'Crear Proyecto',
            'alertas' => $alertas
        ]);
    }

    public static function proyecto(Router $router) {

        session_start();
        isAuth();
        $alertas = [];

        $token = $_GET['url'];
        if(!$token) header('Location: /dashboard');
        //Revisar que la persona que visita el proyecto es el que lo creo
        $proyecto = Proyecto::where('url', $token);
        if($proyecto->usuarioId !== $_SESSION['id']) {
            header('Location: /dashboard');
        }
        

        //Renderizamos la vista(Mostramos la vista)
        $router->render('dashboard/proyecto', [
            'titulo' => $proyecto->proyecto,
            'alertas' => $alertas
        ]);
    }

    public static function perfil(Router $router) {

        session_start();
        isAuth(); //Para saber si ya inicio sesion
        $usuario = Usuario::find($_SESSION['id']);
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $usuario->sincronizar($_POST); //Sincronizamos al usuario con los datos que ya se tienen en la base de datos
            
            $alertas = $usuario->validar_perfil(); //Validamos los campos vacios
            if(empty($alertas)) {

                $existeUsuario = Usuario::where('email', $usuario->email);
                if ($existeUsuario && $existeUsuario->id !== $usuario->id) {
                    Usuario::setAlerta('error', 'Ya hay una persona con este email'); //Mostramos la alerta
                }
                else {
                    $usuario->guardar(); //Guardamos los nuevos datos
                    Usuario::setAlerta('exito', 'Cambios Realizados Exitosamente');

                    $_SESSION['nombre'] = $usuario->nombre; //Asignamos el nombre nuevo a la barra
                }

                $alertas = $usuario->getAlertas(); //Para que almacene las nuevas alertas
            }
        }
        
        //Renderizamos la vista(Mostramos la vista)
        $router->render('dashboard/perfil', [
            'titulo' => 'Perfil',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    public static function cambiar_password(Router $router) {

        session_start();
        isAuth(); //Para saber si ya inicio sesion
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $usuario = Usuario::find($_SESSION['id']);

            //Sincronizamos con los datos del usuario
            $usuario->sincronizar($_POST);

            $alertas = $usuario->nuevo_password(); //Validamos la nueva contraseña
            if(empty($alertas)) {

                $resultado = $usuario->comprobar_password(); //Verificamos que el password si sea correcto
                if($resultado) { //Si el resultado es true
                    
                    unset($usuario->password_actual); //Eliminamos el password_actual (no el original)
                    $usuario->password = $usuario->password_nuevo; //Asignamos el password_nuevo
                    unset($usuario->password_nuevo); //Eliminamos el password_nuevo (porque ya lo pasamos al password original)

                    //Hasheamos el nuevo password
                    $usuario->hashPassword();

                    $resultado = $usuario->guardar(); //Para que lo actualice
                    if ($resultado) {
                        Usuario::setAlerta('exito', 'La contraseña se guardo correctamente');
                        //Redireccionamos al usuario
                        //header('Location: /dashboard');
                    }
                }
                else {
                    Usuario::setAlerta('error', 'La contraseña actual no coincide');
                }

                $alertas = $usuario->getAlertas();
            }
        }

        $router->render('dashboard/cambiar-password', [
            'titulo' => 'Cambiar Password',
            'alertas' => $alertas
        ]);
    }
}