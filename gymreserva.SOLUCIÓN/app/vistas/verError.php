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
        <h2>ERROR AL RESERVA TU CLASE</h2>
    
    <!-- COMPLETAR INDICAR MENSAJE DE ERROR -->
      <?= $mensajeError ?>

      <button onclick="window.history.back();"> Volver </button>
</body>
</html>