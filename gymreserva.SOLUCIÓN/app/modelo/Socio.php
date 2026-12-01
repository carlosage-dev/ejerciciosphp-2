<?php
class Socio {
    private $codigo_socio;
    private $nombre;
    private $contador_asistencias;

    private $bloqueado; 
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
?>