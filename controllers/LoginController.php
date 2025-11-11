<?php

namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController {

    public static function login(Router $router) {

        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $usuario = new Usuario($_POST);

            $alertas = $usuario->validarLogin();
            if (empty($alertas)) {
                
                //Verificamos si el usuario existe(email)
                $usuario = Usuario::where('email', $usuario->email);
                if (!$usuario || !$usuario->confirmado) {
                    Usuario::setAlerta('error', 'El usuario no existe o su cuenta no ha sido confirmada');
                }
                else {
                    //Verificamos que el password sea correcto
                    if (password_verify($_POST['password'], $usuario->password)) {
                        //Iniciamos la Sesión
                        session_start();
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                        //Redireccionamos al usuario
                        header('Location: /dashboard');
                    }
                    else {
                        Usuario::setAlerta('error', 'Password Incorrecto');
                    }
                }
            }

        }
        $alertas = Usuario::getAlertas();

        //Render a la vista
        $router->render('/auth/login', [
            'titulo' => 'Iniciar Sesión',
            'alertas' => $alertas
        ]);
    }

    public static function logout() {
        session_start();
        $_SESSION = [];
        header('Location: /');
    }

    public static function crear(Router $router) {

        $alertas = []; //La inicializamos para que no nos muestre un undefiend
        $usuario = new Usuario; //Objeto vacio

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario->sincronizar($_POST);

            $alertas = $usuario->validarNuevaCuenta(); //Validacion por campos vacios

            if (empty($alertas)) {
                //Verificamos si el usuario existe
                $existeUsuario = Usuario::where('email', $usuario->email); //Este where busca en una columna especifica y un valor
                if ($existeUsuario) {
                    Usuario::setAlerta('error', 'Ya hay alguien registrado con este correo');
                    $alertas = Usuario::getAlertas(); //Como quien dice para recargar las alertas
                }
                else {
                    //Hasheamos el Password
                    $usuario->hashPassword();
                    //Eliminamos el password2 (solo es de referencia para el usuario)
                    unset($usuario->password2); //Unset permite eliminar un elemento
                    //Generamos el token unico
                    $usuario->crearToken();

                    //Creamos el nuevo usuario
                    $resultado = $usuario->guardar();

                    //Enviamos el Email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarConfirmacion();

                    if ($resultado) {
                        header('Location: /mensaje');
                    }
                }
            }
        }

        //Render a la vista
        $router->render('/auth/crear', [
            'titulo' => 'Crear Cuenta',
            'usuario' => $usuario, //Se puedo decir que esto sirve por ejemplo para llamar los atributos del modelo en la vista
            'alertas' => $alertas
        ]);
    }

    public static function olvide(Router $router) {

        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario = new Usuario($_POST); //Crea una nueva instancia
            $alertas = $usuario->validarEmail();

            if (empty($alertas)) {
                //Buscamos al usuario (con el email)
                $usuario = Usuario::where('email', $usuario->email);

                if ($usuario && $usuario->confirmado === "1") {
                    //Generamos un Token Temporal
                    $usuario->crearToken();
                    unset($usuario->password2);

                    //Actualizamos al usuario
                    $usuario->guardar();

                    //Enviamos el Email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarInstrucciones();

                    //Mostramos alerta de Exito
                    Usuario::setAlerta('exito', 'Hemos enviado las instrucciones a tu Email');
                }
                else {
                    Usuario::setAlerta('error', 'Este correo no tiene un usuario asociado a UpTask');
                }
            }
        }
        $alertas = Usuario::getAlertas();

        //Render a la vista
        $router->render('/auth/olvide', [
            'titulo' => 'Olvide mi Password',
            'alertas' => $alertas
        ]);
    }

    public static function restablecer(Router $router) {

        $mostrar = true;
        $token = s($_GET['token']);
        if (!$token) header('Location: /');

        //Buscamos a el usuario con ese token
        $usuario = Usuario::where('token', $token);
        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token no valido');
            $mostrar = false;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            //Añadir el nuevo Password
            $usuario->sincronizar($_POST);
            
            //Validamos el password
            $alertas = $usuario->validarPassword();
            if (empty($alertas)) {
                
                $usuario->hashPassword(); //Hasheamos la nueva contraseña del usuario

                $usuario->token = null; //Eliminamos el token

                $resultado = $usuario->guardar(); //Actualizamos al usuario en la BD
                if ($resultado) {
                    header('Location: /'); //Redireccionamos
                }
            }

        }

        $alertas = Usuario::getAlertas();

        //Render a la vista
        $router->render('/auth/restablecer', [
            'titulo' => 'Restablecer Password',
            'alertas' => $alertas,
            'mostrar' => $mostrar
        ]);
    }

    public static function mensaje(Router $router) {
        
        //Render a la vista
        $router->render('/auth/mensaje', [
            'titulo' => 'Cuenta Creada Exitosamente'
        ]);
    }

    public static function confirmar(Router $router) {
        
        $alertas = [];

        $token = s($_GET['token']);
        if(!$token) header('Location: /');

        //Buscar el usuario que tenga ese Token
        $usuario = Usuario::where('token', $token);
        if (empty($usuario)) {
            //No se encontro un usuario
            Usuario::setAlerta('error', 'Token No Válido');
        }
        else {
            //Confirmamos la cuenta
            $usuario->confirmado = 1; //Cambiamos el estado de confirmado
            $usuario->token = null; //Para borrar el token
            unset($usuario->password2); //Para quitar el password2 
            
            $usuario->guardar(); //Se actualiza el l usuario en la BD
            Usuario::setAlerta('exito', 'Cuenta Comprobada Correctamente');
        }

        $alertas = Usuario::getAlertas(); //Recargamos las alertas

        
        //Render a la vista
        $router->render('/auth/confirmar', [
            'titulo' => 'Cuenta Confirmada',
            'alertas' => $alertas
        ]);
    }
}