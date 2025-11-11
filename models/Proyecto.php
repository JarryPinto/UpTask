<?php 

namespace Model;

class Proyecto extends ActiveRecord {
    //Base de datos 
    public static $tabla = 'proyectos';
    public static $columnasDB = ['id', 'proyecto', 'url', 'usuarioId']; 

    public $id;
    public $proyecto;
    public $url;
    public $usuarioId;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->proyecto = $args['proyecto'] ?? '';
        $this->url = $args['url'] ?? '';
        $this->usuarioId = $args['usuarioId'] ?? '';
    }

    public function validarProyecto() {
        if (!$this->proyecto) {
            self::$alertas['error'][] = 'Debes ingresar el nombre del Proyecto';
        }
        return self::$alertas;
    }

}