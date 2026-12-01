<?php
require_once "Clase.php";
require_once "Socio.php";

class AccesoDatos {
    
    private static $modelo = null;
    private $dbh = null;
    private $stmt = null;
    
    public static function initModelo(){
        if (self::$modelo == null){
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }
    
    
    private function __construct(){
        
        try {
            $dsn = "mysql:host=localhost;dbname=gestionfitness;charset=utf8";
            $this->dbh = new PDO($dsn, "root", "root");
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e){
            echo "Error de conexión ".$e->getMessage();
            exit();
        }
        // Construyo la consulta
        
        
    }

    public function obtenerSocio($codigo_socio) {
        $socio = null;
        $stmt = $this->dbh->prepare("SELECT * FROM Socio WHERE codigo_socio = :codigo_socio");
        $stmt->bindValue(":codigo_socio",$codigo_socio);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Socio');
        if ( $stmt->execute()) {
            $socio  = $stmt->fetch();
        }
        return $socio;
     }

     public function obtenerActividad($actividad,$plazas) {
        $clase = null;
        $stmt = $this->dbh->prepare("SELECT * FROM Clase WHERE actividad = :actividad and plazas_libres >= :plazas");
        $stmt->bindValue(":actividad", $actividad);
        $stmt->bindValue(":plazas", $plazas);
     
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Clase');
        if ( $stmt->execute()) {
            $clase  = $stmt->fetch();
        }
        return $clase;
     }
    
     public function anotarSocioAsistencia($codigo_socio) {
        $stmt = $this->dbh->prepare("UPDATE Socio set contador_asistencias=contador_asistencias+1  WHERE codigo_socio = :codigo_socio");
        $stmt->bindValue(":codigo_socio",$codigo_socio);
        $stmt->execute();
        return $stmt->rowCount(); 
     }

      public function anotarReservaPlaza($codigo_clase,$plazas) {
        $stmt = $this->dbh->prepare("UPDATE Clase set plazas_libres=plazas_libres-:plazas  WHERE codigo_clase=:codigo_clase");
        $stmt->bindValue(":codigo_clase",$codigo_clase);
        $stmt->bindValue(":plazas",$plazas);
        $stmt->execute();
        return $stmt->rowCount(); 
     }


}