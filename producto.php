<?php
	/*-------------------------
	Autor: Cristobal Bello
	Web: mediaexperto.com
	Mail: ingcristobal@mediaexperto.com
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
	$active_clientes="";
	$active_usuarios="";	
	$title="Producto | Lordish";
	
	if (isset($_POST['reference']) and isset($_POST['quantity'])){
    	if ($_POST["reference"] == "tienda") {
			if ($_POST["detalle"] != "") {
				$reference="Se retorno de la tienda (".$_POST['detalle'].")";
			}else { 
				$reference="Se retorno de la tienda"; 
			}
		}elseif ($_POST["reference"] == "sumar") {
			if ($_POST["detalle"] != "") {
				$reference="Se le sumo cantidad (".$_POST['detalle'].")";
			}else { 
				$reference="Se le sumo cantidad"; 
			}
		}elseif ($_POST["reference"] == "otro" && $_POST["detalle"] != "") {
			$reference=mysqli_real_escape_string($con,(strip_tags($_POST["detalle"],ENT_QUOTES)));
		}else{
			$reference="Razon no especificada";
		}
		$quantity=intval($_POST['quantity']);
		$id_producto=intval($_GET['id']);
		$user_id=$_SESSION['user_id'];
		$firstname=$_SESSION['firstname'];
		$fecha=date("Y-m-d H:i:s");
		$update=agregar_stock($id_producto,$quantity);
    	if ($_POST["reference"] == "tienda") {
			$update=eliminar_tienda($id_producto,$quantity);
			$nota="$firstname retiró $quantity producto(s) de la tienda para el almacen";
		}else{
			$nota="$firstname agregó $quantity producto(s) al almacen";
		}
			$consulta=mysqli_query($con,"select * from products where id_producto='$id_producto'");
			$resultado=mysqli_fetch_array($consulta);
				$ubicacion=$resultado['ubicacion'];
				$total=$resultado['stock'];
			guardar_historial($id_producto,$user_id,$fecha,$nota,$reference,$total,$ubicacion);
		if ($update==1){
			$message=1;
		} else {
			$error=1;
		}
	}
	
	if (isset($_POST['reference_remove']) and isset($_POST['quantity_remove'])){
    	if ($_POST["reference_remove"] == "tienda") {
			if ($_POST["detalle_remove"] != "") {
				$reference="Se bajo para la tienda (".$_POST['detalle_remove'].")";
			}else { 
				$reference="Se bajo para la tienda"; 
			}
		}elseif ($_POST["reference_remove"] == "danado") {
			if ($_POST["detalle_remove"] != "") {
				$reference="El articulo estaba dañado (".$_POST['detalle_remove'].")";
			}else { 
				$reference="El articulo estaba dañado"; 
			}
		}elseif ($_POST["reference_remove"] == "otro" && $_POST["detalle_remove"] != "") {
			$reference=mysqli_real_escape_string($con,(strip_tags($_POST["detalle_remove"],ENT_QUOTES)));
		}else{
			$reference="Razon no especificada";
		}
		$quantity=intval($_POST['quantity_remove']);
		$id_producto=intval($_GET['id']);
		$user_id=$_SESSION['user_id'];
		$firstname=$_SESSION['firstname'];
		$fecha=date("Y-m-d H:i:s");
		$update=eliminar_stock($id_producto,$quantity);
    	if ($_POST["reference_remove"] == "tienda") {
			$update=agregar_tienda($id_producto,$quantity);
			$nota="$firstname retiro $quantity producto(s) para la tienda";
		}else{
			$nota="$firstname elimino $quantity producto(s) del almacen";
		}
			$consulta=mysqli_query($con,"select * from products where id_producto='$id_producto'");
			$resultado=mysqli_fetch_array($consulta);
				$ubicacion=$resultado['ubicacion'];
				$total=$resultado['stock'];
		guardar_historial($id_producto,$user_id,$fecha,$nota,$reference,$total,$ubicacion);

		if ($update==1){
			$message=1;
		} else {
			$error=1;
		}
	}
	
	if (isset($_GET['id'])){
		$id_producto=intval($_GET['id']);
		$query=mysqli_query($con,"select * from products where id_producto='$id_producto'");
		$row=mysqli_fetch_array($query);
		
	} else {
		die("Producto no existe");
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
	include("modal/agregar_stock.php");
	include("modal/eliminar_stock.php");
	include("modal/editar_productos.php");
	include("modal/imagen_boton.php");
	
	?>
	
	<div class="container">

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-body">
            <div class="row">
              <div class="col-sm-4 col-sm-offset-2 text-center">

				<a class="lightbox" href="#zoom">
				  <img class="item-img img-responsive" src="<?php echo $row['img'];?>" alt="<?php echo $row['nombre_producto'];?>"> 
				</a>
				<div class="lightbox-target" id="zoom">
				  <img class="img-responsive" src="<?php echo $row['img'];?>" alt="<?php echo $row['nombre_producto'];?>">
				  <a class="lightbox-close" href="#"></a>
				</div>
				  <br>

				  	<a href="" class="btn btn-info" title="Cambiar imagen" data-toggle="modal" data-target="#imagen_boton"> <i class="glyphicon glyphicon-picture"></i> Cambiar imagen </a> 
                    <a href="#" class="btn btn-danger" onclick="eliminar('<?php echo $row['id_producto'];?>')" title="Eliminar"> <i class="glyphicon glyphicon-trash"></i> Eliminar </a> 
					<a href="#myModal2" data-toggle="modal" data-codigo='<?php echo $row['codigo_producto'];?>' data-size='<?php echo $row['size'];?>' data-nombre='<?php echo $row['nombre_producto'];?>' data-categoria='<?php echo $row['id_categoria']?>' data-precio='<?php echo $row['precio_producto']?>' data-xmayor='<?php echo $row['xmayor']?>' data-msrp='<?php echo $row['msrp']?>' data-stock='<?php echo $row['stock'];?>' data-tienda='<?php echo $row['tienda'];?>' data-ubicacion='<?php echo $row['ubicacion'];?>' data-id='<?php echo $row['id_producto'];?>' class="btn btn-info" title="Editar"> <i class="glyphicon glyphicon-pencil"></i> Editar </a>	
					<!-- target="_blank" href="libraries/barcode/vendor/spipu/html2pdf/examples/barcode.php?make_pdf=&bcode=<?php echo $row['codigo_producto'];?>&ent=F&coment=<?php echo $row['nombre_producto'];?>&location=<?php echo $row['ubicacion'];?>&pic=&qty=1" -->
					<div style="width: 150px; position: relative; height: 70px; margin: 10px 0 0 30%;">
						<a class="barcode" target="_blank" id="imprimir" href="libraries/barcode/vendor/spipu/html2pdf/examples/barcode.php?make_pdf=&bcode=<?php echo $row['codigo_producto'];?>&ent=F&nombre=<?php echo $row['nombre_producto'];?>&precio=<?php echo $row['precio_producto'];?>&msrp=<?php echo $row['msrp'];?>&size=<?php echo $row['size'];?>" onclick="qtyFunction()">
				  		<img class="barcode_img" src="img/imprimir.jpg"  alt="Imprimir Etiqueta">
				  		<p>Imprimir Etiqueta</p>
				  	<!--	<img class="barcode_img" src="img/barcode.png" width="210" height="90" style="position:absolute;"> 
				  		<img class="barcode_img" src="https://www.upcindex.com/upc-<?php echo $row['codigo_producto'];?>-barcode.png" width="150" height="60" style="position:absolute; top: 8px; left: 117px;"> -->
						</a>
					</div>
					<script>
						function qtyFunction() {
						    var txt;
						    var qty = prompt("Cantidad De Etiquetas A Imprimir:", "1");
						    if (qty == null || qty == "") {
						     //   txt = "No se introdujo cantidad.";
						    } else {
						        cant = "&qty=" + qty;
						        var a = document.getElementById('imprimir');
						    	a.href+=cant;
						    }
						   // var a = document.getElementById('imprimir');
						  //  a.href+= "&qty=5";
						   // document.getElementById("demo").innerHTML = txt;
						}
					</script>
					
              </div>
			  
              <div class="col-sm-4 text-left">
                <div class="row margin-btm-20">
                    <div class="col-sm-12">
                      <span class="item-title"> <?php echo $row['nombre_producto'];?></span>
                    </div>
                    <div class="col-sm-12 margin-btm-10">
                      <span class="item-number"><b>Size: </b><?php echo $row['size'];?></span>
                    </div>
                    <div class="col-sm-12 margin-btm-10">
                      <span class="item-number"><b>Codigo: </b><?php echo $row['codigo_producto'];?></span>
                    </div>
                    <div class="col-sm-12 margin-btm-10">
                      <span class="item-number item-ubicacion"><b>Ubicación: </b><?php echo $row['ubicacion'];?></span>
                    </div>
                    <div class="col-sm-12 margin-btm-10">
                      <span class="item-number"><b>MSRP: </b>$ <?php echo number_format($row['msrp'],2);?></span>
                    </div>
                    <div class="col-sm-6" style="border-width: 1px; border-color: black; border-style: solid;">
                      <span class="current-stock">Almacen:</span> <br/>
                      <span class="item-quantity" style="color: red;"><?php echo number_format($row['stock']);?></span>
                    </div>
                    <div class="col-sm-6" style="border-width: 1px; border-color: black; border-style: solid;">
                      <span class="current-stock">Tienda:</span> <br/>
                      <span class="item-quantity" style="color: black;"><?php echo number_format($row['tienda']);?></span>
                    </div>


					<div class="col-sm-6" style="background-color: #ccffe6; border-width: 1px; border-color: black; border-style: solid;">
                      <span class="current-stock"> Precio venta:  </span><br/>
                      <span class="item-price">$ <?php echo number_format($row['precio_producto']).".99";?></span>
                    </div>
					<div class="col-sm-6" style="background-color: #ccffe6; border-width: 1px; border-color: black; border-style: solid;">
                      <span class="current-stock"> Al por mayor:  </span><br/>
                      <span class="item-price" style="font-style: italic; color: #41a446;">$ <?php echo number_format($row['xmayor'],2);?></span>
                    </div>
					
                    <div class="col-sm-12 margin-btm-10">
					</div>
                    <div class="col-sm-6 col-xs-6 col-md-4 ">
                      <a href="" data-toggle="modal" data-target="#add-stock">
                      	<button type='button' class="btn btn-success">
                      	<img width="30px"  src="img/mas.png">CANTIDAD
                      	</button>
                      </a>
                    </div>
                    
                    <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2">
                    	<div> &nbsp </div>
                    </div>

                    <div class="col-sm-6 col-xs-6 col-md-4">
                      <a href="" data-toggle="modal" data-target="#remove-stock">
                      	<button type='button' class="btn btn-success">
                      		<img width="30px"  src="img/menos.png">CANTIDAD
                      	</button>
                      </a>
                    </div>
                    <div class="col-sm-12 margin-btm-10">
                    </div>
                    
                   
                                    </div>
              </div>
            </div>
            <br>
            <div class="row">

            <div class="col-sm-8 col-sm-offset-2 text-left">
                  <div class="row">
                    <?php
						if (isset($message)){
							?>
						<div class="alert alert-success alert-dismissible" role="alert">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong>Aviso!</strong> Datos procesados exitosamente.
						</div>	
							<?php
						}
						if (isset($error)){
							?>
						<div class="alert alert-danger alert-dismissible" role="alert">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong>Error!</strong> No se pudo procesar los datos.
						</div>	
							<?php
						}
					?>	
					 <table class='table table-bordered'>
						<tr>
							<th class='text-center' colspan=6 >HISTORIAL DE INVENTARIO</th>
						</tr>
						<tr>
							<td>Fecha</td>
							<td>Hora</td>
							<td>Descripción</td>
							<td>Referencia</td>
							<td class='text-center'>Total</td>
							<td class='text-center'>Ubicacion</td>
						</tr>
						<?php
							$query=mysqli_query($con,"select * from historial where id_producto='$id_producto'");
							while ($row=mysqli_fetch_array($query)){
								?>
						<tr>
							<td><?php echo date('d/m/Y', strtotime($row['fecha']));?></td>
							<?php $hora = strtotime($row['fecha']) - 21600; ?>
							<td><?php echo date('g:i a', $hora);?></td>
							<td><?php echo $row['nota'];?></td>
							<td><?php echo $row['referencia'];?></td>
							<td class='text-center'><?php echo number_format($row['cantidad']);?></td>
							<td class='text-center'><?php echo $row['ubicacion'];?></td>
						</tr>		
								<?php
							}
						?>
					 </table>
                  </div>
                                    
                                    
				</div>
            </div>
          </div>
        </div>
    </div>
</div>



</div>

	
	<?php
	include("footer.php");
	?>
	<script type="text/javascript" src="js/productos.js"></script>
  </body>
</html>
<script>
$( "#editar_producto" ).submit(function( event ) {
  $('#actualizar_datos').attr("disabled", true);
  
 var parametros = $(this).serialize();
	 $.ajax({
			type: "POST",
			url: "ajax/editar_producto.php",
			data: parametros,
			 beforeSend: function(objeto){
				$("#resultados_ajax2").html("Mensaje: Cargando...");
			  },
			success: function(datos){
			$("#resultados_ajax2").html(datos);
			$('#actualizar_datos').attr("disabled", false);
			window.setTimeout(function() {
				$(".alert").fadeTo(500, 0).slideUp(500, function(){
				$(this).remove();});
				//location.replace('stock.php');
				//location.reload();
				location = window.location.href;
			}, 300);
		  }
	});
  event.preventDefault();
})

	$('#myModal2').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget) // Button that triggered the modal
		var codigo = button.data('codigo') // Extract info from data-* attributes
		var nombre = button.data('nombre')
		var categoria = button.data('categoria')
		var precio = button.data('precio')
		var msrp = button.data('msrp')
		var xmayor = button.data('xmayor')
		var stock = button.data('stock')
		var tienda = button.data('tienda')
		var ubicacion = button.data('ubicacion')
		var size = button.data('size')
		var id = button.data('id')
		var modal = $(this)
		modal.find('.modal-body #mod_codigo').val(codigo)
		modal.find('.modal-body #mod_nombre').val(nombre)
		modal.find('.modal-body #mod_categoria').val(categoria)
		modal.find('.modal-body #mod_precio').val(precio)
		modal.find('.modal-body #mod_msrp').val(msrp)
		modal.find('.modal-body #mod_xmayor').val(xmayor)
		modal.find('.modal-body #mod_stock').val(stock)
		modal.find('.modal-body #mod_tienda').val(tienda)
		modal.find('.modal-body #mod_ubicacion').val(ubicacion)
		modal.find('.modal-body #mod_size').val(size)
		modal.find('.modal-body #mod_id').val(id)
	})
	
	function eliminar (id){
		var q= $("#q").val();
		if (confirm("Realmente deseas eliminar el producto")){	
			location.replace('stock.php?delete='+id);
		}
	}
</script>