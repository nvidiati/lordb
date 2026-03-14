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

	/////// SUBIENDO PICKING LIST CSV //////////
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
   /////// FIN SUBIENDO PICKING LIST CSV //////////

  ///////  SUBIENDO LISTA PRODUCTOS CSV //////////

 if ( isset($_POST["product_list"] ) ) {
	if ( isset($_FILES["file"])) {

            //if there was an error uploading the file
        if ($_FILES["file"]["error"] > 0) {
            echo "Return Code: " . $_FILES["file"]["error"] . "<br />";
            $error=1;

        }
        else {
             //Store file in directory "upload" with the name of "uploaded_file.txt"
            $storagename = "new_product_list.csv";
            move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $storagename);
         //   header ("Location: picking.php?pickmessage=1&picktienda=1");
            ////////////////////////////////

            $CSVfp = fopen("upload/new_product_list.csv", "r");
							if($CSVfp !== FALSE) {
							 while(! feof($CSVfp)) {
							  $data = fgetcsv($CSVfp, 1000, ",");
							  if ($data[0]<1) {
							  	
							  }else{

							  		$codigo_producto= mysqli_real_escape_string($con, $data[0]);
							  		$nombre_producto= mysqli_real_escape_string($con, $data[1]);
							  		$precio=$data[2];
							  		$qty=$data[3];
							  		$categoria=$data[4];
									$ubicacion=$data[5];
									$msrp=$data[6];
									$xmayor=$data[7];
									$tienda=$data[8];
									$total=$data[9];
									$size=$data[10];
									$fecha=date("Y-m-d H:i:s");
									$img="img/images/stock.png";
									
							  		
							  		//agrega producto a la base de datos
									agregar_lista_productos($codigo_producto,$nombre_producto,$fecha,$precio,$qty,$categoria,$ubicacion,$msrp,$xmayor,$tienda,$img,$total,$size);

									//////////////////
								  		$consulta=mysqli_query($con,"select * from products where codigo_producto='$codigo_producto'");
										$resultado=mysqli_fetch_array($consulta);
											$id=$resultado['id_producto'];
									//////////////////

								  	$user=$_SESSION['user_id'];
								  	$firstname=$_SESSION['firstname'];
									$nota="$firstname agrego $total de este producto con una lista de importacion";
									$reference="Lista de Importacion";

									//le agrega un historial
							  		guardar_historial($id,$user,$fecha,$nota,$reference,$qty,$ubicacion);
							  	}
							  }
							  $messages[] = "La lista de productos fueron ingreados satisfactoriamente.";
							 }
							fclose($CSVfp);

 			////////////////////////////////
        }

     }
 }
   /////// FIN SUBIENDO LISTA PRODUCTOS CSV //////////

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
	
    <div class="container">
	<div class="panel panel-success">
		<div class="panel-heading">
		    <div class="btn-group pull-right">
				<a href="stock.php">
				<button type='button' class="btn btn-success" data-toggle="modal"><span class="glyphicon glyphicon-list" ></span> Modo Mosaico </button>
				</a>
			</div>

			<div class="btn-group pull-right">
			<div> &nbsp </div>
			</div>

			<div class="dropdown btn-group pull-right">
			  <button class="btn btn-success" type="button" data-toggle="dropdown"><span class="glyphicon glyphicon-minus"></span> Picking List
			  <span class="caret"></span></button>
			  <ul class="dropdown-menu">
			    <li><a href="" data-toggle="modal" data-target="#picking_boton">Nuevo Picking List</a></li>
			    <li><a href="picking.php">Ver Ultimo Picking List</a></li>
			  </ul>
			</div>

			<div class="btn-group pull-right">
			<div> &nbsp </div>
			</div>

			<div class="dropdown btn-group pull-right">
			  <button class="btn btn-success" type="button" data-toggle="dropdown"><span class="glyphicon glyphicon-plus"></span> Nuevo Producto
			  <span class="caret"></span></button>
			  <ul class="dropdown-menu">
			    <li><a href="" data-toggle="modal" data-target="#nuevoProducto">Agregar un producto</a></li>
			    <li><a href="" data-toggle="modal" data-target="#listaProductos">Agregar lista de productos</a></li>
			  </ul>
			</div>
			<div class="btn-group pull-right">
			<div> &nbsp </div>
			</div>
			<div class="btn-group pull-right">
				<a href="backup.php">
				<button type='button' class="btn btn-success" data-toggle="modal"><span class="glyphicon glyphicon-inbox" ></span> Backup </button>
				</a>
			</div>

			<h4><i class='glyphicon glyphicon-search'></i> Consultar inventario</h4>
		</div>
		<div class="panel-body">
		
			<?php
			include("modal/picking_boton.php");
			include("modal/registro_productos.php");
			include("modal/registro_productos_list.php");
			include("modal/editar_productos.php");
			?>
			<form class="form-horizontal" role="form" id="datos">			
				<div class="row">
					<div class='col-md-4'>
						<label>Filtrar por código o nombre</label>
						<input type="text" class="form-control" id="q" placeholder="Código o nombre del producto" onkeyup='load(1);' onkeypress="return pulsar(event)" autofocus/>
					</div>
					
					<div class='col-md-4'>
						<label>Filtrar por categoría</label>
						<select class='form-control' name='id_categoria' id='id_categoria' onchange="load(1);">
							<option value="">Selecciona una categoría</option>
							<?php 
							$query_categoria=mysqli_query($con,"select * from categorias order by nombre_categoria");
							while($rw=mysqli_fetch_array($query_categoria))	{
								?>
							<option value="<?php echo $rw['id_categoria'];?>"><?php echo $rw['nombre_categoria'];?></option>			
								<?php
							}
							?>
						</select>
					</div> 	
					<div class='col-md-12 text-center'>
						<span id="loader"></span>
					</div>
				</div>
				<hr>
				<div class='row-fluid'>
					<div id="resultados">
						<!-- MENSAJE DE SUCESS PARA LISTA DE PRODUCTOS -->
						<?php
							if (isset($messages)){
								
								?>
								<div class="alert alert-success" role="alert">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong>¡Bien hecho!</strong>
										<?php
											foreach ($messages as $message) {
													echo $message;
												}
											?>
								</div>
								<?php
							}
						?>
						<!-- FIN MENSAJE DE SUCESS PARA LISTA DE PRODUCTOS -->
					</div><!-- Carga los datos ajax -->
				</div>	
				<div class='row'>
					<div class='outer_div'></div><!-- Carga los datos ajax -->
				</div>
			</form> 
				
			
			
			
  </div>
</div>
		 
	</div>
	<hr>
	<?php
	include("footer.php");
	?>
	<script type="text/javascript" src="js/productos_list.js"></script>
  </body>
</html>
<script>


function pulsar(e) { 
  tecla = (document.all) ? e.keyCode :e.which; 
  return (tecla!=13); 
} 


/////////////////////////

function eliminar (id){
		var q= $("#q").val();
		var id_categoria= $("#id_categoria").val();
		$.ajax({
			type: "GET",
			url: "./ajax/buscar_productos_list.php",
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
        div.innerHTML = "CARGANDO LISTA DE PRODUCTOS...<br />";
        div.style.cssText = 'position: fixed; top: 48%; left: 35%; z-index: 5000; width: 500px; height: 150px; font-size: 18px; padding-top: 50px; box-shadow: 1px 1px 50px #888888; text-align: center; background: #fff; border: 0;';
        div.appendChild(img);
        document.body.appendChild(div);
        return true;
    }
/////////////////////////////////////////////

</script>