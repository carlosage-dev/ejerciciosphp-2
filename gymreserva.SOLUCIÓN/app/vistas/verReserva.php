<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error en la Reserva</title>
     <link rel="stylesheet" href="../estilos.css">
    
</head>
<body>
    <div class="container">
        <img src="../logo.png"  class="logo-img">
        <h2>ACTIVIDAD RESERVADA </h2>
    
    <!-- COMPLETAR  DATOS DE LA RESERVA -->
    Muchas gracias <?= $socio->nombre ?> <br>
    Se ha reservado su clase <?= $clase->actividad ?><br>
    En la sala <?= $clase->instalacion ?> <br>
     <button onclick="window.history.back();"> Volver </button>
</body>
</html>
