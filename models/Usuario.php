<?php

namespace Model;

class Usuario extends ActiveRecord {

    //Base de datos
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'email', 'password', 'token', 'confirmado'];

    public $id;
    public $nombre;
    public $email;
    public $password;
    public $password2;
    public $token;
    public $confirmado;
    public $password_actual;
    public $password_nuevo;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->password2 = $args['password2'] ?? '';
        $this->password_actual = $args['password_actual'] ?? '';
        $this->password_nuevo = $args['password_nuevo'] ?? '';
        $this->token = $args['token'] ?? '';
        $this->confirmado = $args['confirmado'] ?? 0; //Este como es un TynInt no hace string vacios
    }

    //Validar el login
    public function validarLogin() {

        if (!$this->email) {
            self::$alertas['error'][] = 'Debes Ingresar tu Email';
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {  //Retorna true o false dependiendo si cumple con la estrutura adecuada de un email
            self::$alertas['error'][] = 'Email no Válido';
        }
        if (!$this->password) {
            self::$alertas['error'][] = 'El Password no puede ir vacio';
        }
        return self::$alertas;
    }

    //validacion para cuentas nuevas
    public function validarNuevaCuenta() {

        if (!$this->nombre) {
            self::$alertas['error'][] = 'Debes Ingresar tu Nombre';
        }
        if (!$this->email) {
            self::$alertas['error'][] = 'Debes Ingresar tu Email';
        }
        if (!$this->password) {
            self::$alertas['error'][] = 'El Password no puede ir vacio';
        }
        if (strlen($this->password) < 6) {
            self::$alertas['error'][] = 'Tu Password debe contener al menos 6 caracteres';
        }
        if($this->password !== $this->password2) {
            self::$alertas['error'][] = 'Los Password son diferentes';
        }

        return self::$alertas;
    }

    //Valida un Email
    public function validarEmail() {
        if (!$this->email) {
            self::$alertas['error'][] = 'Debes Ingresar tu Email';
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {  //Retorna true o false dependiendo si cumple con la estrutura adecuada de un email
            self::$alertas['error'][] = 'Email no Válido';
        }

        return self::$alertas;
    }

    //Valida un Password
    public function validarPassword() {
        if (!$this->password) {
            self::$alertas['error'][] = 'El Password no puede ir vacio';
        }
        if (strlen($this->password) < 6) {
            self::$alertas['error'][] = 'Tu Password debe contener al menos 6 caracteres';
        }

        return self::$alertas;
    }

    //Valida un nuevo Password
    public function nuevo_password() : array {
        if (!$this->password_actual) {
            self::$alertas['error'][] = 'Debes Ingresar tu Password Actual';
        }
        if (!$this->password_nuevo) {
            self::$alertas['error'][] = 'Debes Ingresar el Nuevo Password';
        }
        if (strlen($this->password_nuevo) < 6) {
            self::$alertas['error'][] = 'Tu Nuevo Password debe contener al menos 6 caracteres';
        }

        return self::$alertas;
    }

    //Valida si el password actual si es igual al de la sesión
    public function comprobar_password() : bool {
        return password_verify($this->password_actual, $this->password);
    }

    //Validar edicion de perfil
    public function validar_perfil() {
        if (!$this->nombre) {
            self::$alertas['error'][] = 'Debes Ingresar el Nuevo Nombre';
        }
        if (!$this->email) {
            self::$alertas['error'][] = 'Debes Ingresar el Nuevo Email';
        }

        return self::$alertas;
    }

    //Hashea el Password del Usuario
    public function hashPassword() : void {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    //Genera un Token Unico
    public function crearToken() : void {
        $this->token = uniqid(); //uniqid no se recomienda para hashear passwords
    }
}