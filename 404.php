<?php
  require_once ("config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
  require_once ("config/conexion.php");//Contiene funcion que conecta a la base de datos
  include("funciones.php");

  $active_productos="active";
  $title="Pagina no econtrada | Lordish";
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include("head.php");?>
  </head>
  <body>
  <?php
  include("navbar.php");
  ?>
  
<div class="wrapper row2" style="text-align: center;">
  <div id="container" class="clear">
    <!-- ####################################################################################################### -->
    <!-- ####################################################################################################### -->
    <!-- ####################################################################################################### -->
    <!-- ####################################################################################################### -->
    <section id="fof" class="clear">
      <!-- ####################################################################################################### -->
      <div class="hgroup" style="margin: 0 auto;">
        <h1>Oops algo anda mal !</h1>
        <h2>404 Error</h2>
      </div>
      <p>Por alguna razon la pagina a la que intentas acceder no pudo ser en contrada en nuestro servidor</p>
      <p>Volver <a href="javascript:history.go(-1)">atras</a> or <a href="index.php">Inicio</a></p>
      <!-- ####################################################################################################### -->
      <img src="img/logo.png" style="margin-top: 0px;">
    </section>
    <!-- ####################################################################################################### -->
    <!-- ####################################################################################################### -->
    <!-- ####################################################################################################### -->
    <!-- ####################################################################################################### -->
  </div>
</div>

</body>
</html>
