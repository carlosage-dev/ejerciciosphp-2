<?php
class Clase {
    private $codigo_clase;
    private $actividad;
    private $instalacion;
    private $precio_sesion;
    private  $plazas_libres;

   function __get($name){
        if ( property_exists($this,$name)){
            return $this->$name;
        }
    }

    function __set ($name,$value){
         if ( property_exists($this,$name)){
            $this->$name = $value;
        }
    }

}
