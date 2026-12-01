<?php
require_once "modelo/AccesoDatos.php";

// CASO A: Validar si los campos existen y no están vacíos
if (empty($_POST['codigo_socio']) || empty($_POST['actividad'])
    || empty($_POST['plazas'])) {
    $mensajeError = "No se han rellenado todos los datos obligatorios del formulario.";
    include 'vistas/verError.php';
    exit;
}


if (!is_numeric($_POST['plazas']) || $_POST['plazas'] <= 0){
    $mensajeError = "El valor de plazas no es correcto .";
    include 'vistas/verError.php';
    exit;
}

$codigo_socio = intval($_POST['codigo_socio']);
$actividad = trim($_POST['actividad']);
$plazas = intval($_POST['plazas']);

$db = AccesoDatos::initModelo();

// CASO B: Validar si existe el socio
$socio = $db->obtenerSocio($codigo_socio);
if (!$socio) {
    $mensajeError = "No existe ningún socio asociado a ese código en el sistema.";
    include 'vistas/verError.php';
    exit;
}

// CASO C: El socio está bloqueado 
if ($socio->bloqueado == 1) {
    $mensajeError = " El socio " . $socio->nombre . " está bloqueado ";
    include 'vistas/verError.php';
    exit;
}

// CASO D: El usuario ya ha realizado una reserva las ultimas 24 horas
if (isset($_COOKIE[$codigo_socio]) ) {
    $mensajeError = " El socio " . $socio->nombre . " ya ha realizado una reserva en las últimas horas ";
    include 'vistas/verError.php';
    exit;
}

$clase = $db->obtenerActividad($actividad,$plazas);
if ($clase == null) {
    $mensajeError = " No hay plazas disponibles para la actividad de ". $actividad;
    include 'vistas/verError.php';
    exit;
}
setcookie($codigo_socio,"reservado",time()+ 24*3600);
$db->anotarSocioAsistencia($codigo_socio);
$db->anotarReservaPlaza($clase->codigo_clase,$plazas);
include 'vistas/verReserva.php';

