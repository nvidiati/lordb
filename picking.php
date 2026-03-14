<?php
	/*-------------------------
	Autor: Obed Alvarado
	Web: obedalvarado.pw
	Mail: info@obedalvarado.pw
	---------------------------*/
	session_start();
	if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: login.php");
		exit;
        }

	/* Connect To Database*/
	require_once ("config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("config/conexion.php");//Contiene funcion que conecta a la base de datos
	include("funciones.php");
	
	$active_productos="active";
	$title="Inventario | Lordish";

	if (isset($_POST['pickup']) and isset($_POST['nu'])){
		$nu=$_POST['nu'];
		$sacado=1;
		for ($i=1; $i <= $nu; $i++) { 
			$quantity=intval($_POST['qty'.$i]);
			$id_producto=intval($_POST['id_producto_'.$i]);
			$user_id=$_SESSION['user_id'];
			$firstname=$_SESSION['firstname'];
			$nota="$firstname tomo $quantity de este producto(s) para la tienda";
			$fecha=date("Y-m-d H:i:s");
			$reference="Picking List";
			$update=eliminar_stock($id_producto,$quantity);
			$uptienda=agregar_tienda($id_producto,$quantity);
				$consulta=mysqli_query($con,"select * from products where id_producto='$id_producto'");
				$resultado=mysqli_fetch_array($consulta);
					$ubicacion=$resultado['ubicacion'];
					$total=$resultado['stock'];
			guardar_historial($id_producto,$user_id,$fecha,$nota,$reference,$total,$ubicacion);
		}		
		if ($update==1){
			$message=1;
        	header ("Location: picking.php?message=1");
		} else {
			$error=1;
		}
	}
if (isset($_GET["message"])) {
		$message=1;
	}
	/////// SUBIENDO ARCHIVO CSV //////////
if ( isset($_POST["csv"]) ) {
	if ( isset($_FILES["file"])) {

            //if there was an error uploading the file
        if ($_FILES["file"]["error"] > 0) {
            echo "Return Code: " . $_FILES["file"]["error"] . "<br />";
            $error=1;

        }
        else {
             //Store file in directory "upload" with the name of "uploaded_file.txt"
            $storagename = "uploaded_file.csv";
            move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $storagename);
            header ("Location: picking.php?pickmessage=1&picktienda=1");
 
        }

     }
 }


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include("head.php");?>
  </head>
  <body>
	<?php
	include("navbar.php");
	include("modal/picking_boton.php");
	?>
	
    <div class="container">
	<div class="panel panel-success">
		<div class="panel-heading">
		    
			<div class="btn-group pull-right">
				<a href="" data-toggle="modal" data-target="#picking_boton">
					<button type='button' class="btn btn-success" data-toggle="modal"><span class="glyphicon glyphicon-minus" ></span> Nuevo Picking List</button>
				</a>
			</div>
			<div class="btn-group pull-right">
			<div> &nbsp </div>
			</div>
			<div class="btn-group pull-right">
				<a href="stock.php">
					<button type='button' class="btn btn-success" data-toggle="modal"><span class="glyphicon glyphicon-arrow-left" ></span> Volver atras</button>
				</a>
			</div>
			
			<h4><i class='glyphicon glyphicon-bullhorn'></i> PICKING LIST</h4>
		</div>
		<div class="panel-body">
		
			
			<form class="form-horizontal" role="form" id="datos" method="POST" onsubmit="ShowLoading()">			
				<div class="row">
					<div class='col-md-4'>

						<?php
							$CSVfp = fopen("upload/uploaded_file.csv", "r");
							if($CSVfp !== FALSE) {
							 $i=0;
							 while(! feof($CSVfp)) {
							  $data = fgetcsv($CSVfp, 1000, ",");
							  if ($data[0]<1) {
							  	
							  }else{
							  	echo '<input type="hidden" id="q'.$i.'" value="'.$data[0].'" onkeyup="load(1);">';
							  	echo '<input type="hidden" id="n'.$i.'" value="'.$data[2].'" onkeyup="load(1);">';
							  	if (isset($sacado)) {
							  		echo '<input type="hidden" id="ready" value="ready" onkeyup="load(1);">';
							  	}
							  	if (isset($_GET['picktienda'])) {
							  		
							  		$pickcodigo=$data[0];
									$pickqty=intval($data[2]);
							  		eliminar_tienda($pickcodigo,$pickqty);
							  		//////////////////
							  		$consult=mysqli_query($con,"select * from products where codigo_producto='$pickcodigo'");
									$result=mysqli_fetch_array($consult);
										$pickubi=$result['ubicacion'];
										$picktotal=$result['stock'];
										$pickid=$result['id_producto'];
								  	$pickuser=$_SESSION['user_id'];
									$not="Resta auto. $pickqty de la tienda segun el picking list";
									$fech=date("Y-m-d H:i:s");
									$referen="Picking Ajust.";
							  		guardar_historial($pickid,$pickuser,$fech,$not,$referen,$picktotal,$pickubi);
							  	}
							  }
								
							  $i++;
							 }
							 	echo '<input type="hidden" id="cant" value="'.($i-2).'" onkeyup="load(1);">';
							}
							fclose($CSVfp);
						?>

					</div>
					
					<div class='col-md-12 text-center'>
						<span id="loader"></span>
					</div>
				</div>
				<hr>
				<div class='row-fluid'>
					<div id="resultados"></div><!-- Carga los datos ajax -->
				</div>	
				<div class='row'>

					<?php
						if (isset($message)){
							?>
						<div class="alert alert-success alert-dismissible" role="alert" style="background-color: #81de5b; border-color: #3fd800; color: #044806;">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong>Felicidades! - Ya saliste de e´to.</strong> Puedes salir de esta pagina cuando quieras.
						</div>	
							<?php
						}
						if (isset($_GET['pickmessage'])){
							?>
						<div class="alert alert-success alert-dismissible" role="alert" style="background-color: #acd49c; border-color: #3fd800; color: #044806;">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  Picking List generado exitosamente. Puedes comenzar a sacar productos.
						</div>	
							<?php
						}
						if (isset($notfound)){
							?>
						<div class="alert alert-danger alert-dismissible" role="alert" style="background-color: #bb3f10; border-color: #980000;">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong>Advertencia!</strong> Uno o varios productos no se encontraron en la base de datos o estan duplicados en el archivo CSV subido.
						</div>
							<?php
						}


						if (isset($error)){
							?>
						<div class="alert alert-danger alert-dismissible" role="alert" style="background-color: #bb3f10; border-color: #980000;">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong>Error!</strong> No se pudo procesar los datos.
						</div>	
							<?php
						}
					?>	
					<div class='outer_div'></div><!-- Carga los datos ajax -->
				</div>
				<div class="col-md-12 col-lg-12" >
				<button type="submit" class="btn btn-primary glyphicon glyphicon-floppy-saved" id="guardar_datos" style="float:right;"><span style="font-size: 18px;"> Enviar</span></button>
				</div>
			</form> 
				
			
			
			
  </div>
</div>
		 
	</div>
	<hr>
	<?php
	include("footer.php");
	?>
	<script type="text/javascript" src="js/picking.js"></script>
  </body>
</html>
<script>
function eliminar (id){
		var q= $("#q").val();
		var id_categoria= $("#id_categoria").val();
		$.ajax({
			type: "GET",
			url: "./ajax/picking_final.php",
			data: "id="+id,"q":q+"id_categoria="+id_categoria,
			 beforeSend: function(objeto){
				$("#resultados").html("Mensaje: Cargando...");
			  },
			success: function(datos){
			$("#resultados").html(datos);
			load(1);
			}
		});
	}
		
	$(document).ready(function(){
			
		<?php 
			if (isset($_GET['delete'])){
		?>
			eliminar(<?php echo intval($_GET['delete'])?>);	
		<?php
			}
		
		?>	
	});
		
$( "#guardar_producto" ).submit(function( event ) {
  $('#guardar_datos').attr("disabled", true);
  
 var parametros = $(this).serialize();
	 $.ajax({
			type: "POST",
			url: "ajax/nuevo_producto.php",
			data: parametros,
			 beforeSend: function(objeto){
				$("#resultados_ajax_productos").html("Mensaje: Cargando...");
			  },
			success: function(datos){
			$("#resultados_ajax_productos").html(datos);
			$('#guardar_datos').attr("disabled", false);
			load(1);
		  }
	});
  event.preventDefault();
})

/////////////////////////////////////////////////
    function ShowLoading(e) {
        var div = document.createElement('div');
        var img = document.createElement('img');
        img.src = 'img/ajax-loader.gif';
        div.innerHTML = "PROCESANDO... (Esto puede tardar unos minutos)...<br /> <pan style='color:red;'>¡¡NO ACTUALIZAR LA PAGINA!!</pan><br />";
        div.style.cssText = 'position: fixed; top: 48%; left: 35%; z-index: 5000; width: 500px; height: 150px; font-size: 18px; padding-top: 50px; box-shadow: 1px 1px 50px #888888; text-align: center; background: #fff; border: 0';
        div.appendChild(img);
        document.body.appendChild(div);
        return true;
    }
/////////////////////////////////////////////

</script>