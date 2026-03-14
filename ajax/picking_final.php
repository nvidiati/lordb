<?php

	/*-------------------------
	Autor: Obed Alvarado
	Web: obedalvarado.pw
	Mail: info@obedalvarado.pw
	---------------------------*/
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	//Archivo de funciones PHP
	include("../funciones.php");
	$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
	if (isset($_GET['id'])){
		$id_producto=intval($_GET['id']);
		if ($delete1=mysqli_query($con,"DELETE FROM products WHERE id_producto='".$id_producto."'")){
		?>
			<div class="alert alert-success alert-dismissible" role="alert">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			  <strong>Aviso!</strong> Datos eliminados exitosamente.
			</div>
			<?php 
		}else {
			?>
			<div class="alert alert-danger alert-dismissible" role="alert">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			  <strong>Error!</strong> Lo siento algo ha salido mal intenta nuevamente.
			</div>
			<?php
			
		}
			
		 	
		
	}
	
	if($action == 'ajax'){
		// escaping, additionally removing everything that could be (html/javascript-) code
		 $q=array();
		 $q=($_REQUEST['q']);
		 $n=($_REQUEST['n']);
		 $qn=array_combine($q,$n);
		 if (isset($_REQUEST['ready'])) {
		 	$ready=1;
		 }


		 $Table = "products";
		 $Where = "";
		 $Where = "WHERE (";
			for ( $i=1 ; $i<count($q) ; $i++ )
			{
			//	$Where .= "codigo_producto LIKE '%".$q[$i]."%' OR ";
				$Where .= "codigo_producto = '".$q[$i]."' OR ";

			}
			$Where = substr_replace( $Where, "", -3 );
			$Where .= ')';


		$Where.=" order by ubicacion asc";
		include 'pagination.php'; //include pagination file
		//pagination variables
		$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
		$per_page = 500; //how much records you want to show
		$adjacents  = 4; //gap between pages after number of adjacents
		$offset = ($page - 1) * $per_page;
		//Count the total number of row in your table*/
		$count_query   = mysqli_query($con, "SELECT count(*) AS numrows FROM $Table  $Where");
		$row= mysqli_fetch_array($count_query);
		$numrows = $row['numrows'];
		if ($numrows < (count($q)-1)) {
			$notfound=1;
		}
		$total_pages = ceil($numrows/$per_page);
		$reload = './productos.php';
		//main query to fetch the data
		$sql="SELECT * FROM  $Table $Where LIMIT $offset,$per_page";
		$query = mysqli_query($con, $sql);
		//loop through fetched data
		if ($numrows>0){
			
			?>
			 
			<!--************************************************************************ -->  
			<div class="col-sm-12 text-left">
                  <div class="row">
                  	<?php
					
					if (isset($notfound)){
							?>
						<div class="alert alert-danger alert-dismissible" role="alert" style="background-color: #ccb723; border-color: #980000;">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong>Advertencia!</strong> Uno o varios productos no se encontraron en la base de datos o estan duplicados en el archivo CSV subido.<br/>
						  	<table style="width:300px; border: 1px solid black; border-collapse: collapse;">
								<tr style="border: 1px solid black; border-collapse: collapse;">
									<th style="border: 1px solid black; border-collapse: collapse; background-color: #b33333;color: #fff; text-align: center;">Codigo Producto</th>
								 	<th style="border: 1px solid black; border-collapse: collapse; background-color: #b33333;color: #fff; text-align: center">Mensaje</th> 
								</tr>
						<?php
						/////////////////////////////
						for ( $i=1 ; $i<count($q) ; $i++ )
						{
							$codigo=$q[$i];
							$sql2="SELECT * FROM  products WHERE codigo_producto = $codigo";
							$query2 = mysqli_query($con, $sql2);
							if(!$query2 ||mysqli_num_rows($query2) == 0) {
								?>
									 <tr style="border: 1px solid black; border-collapse: collapse;">
									    <td style="border: 1px solid black; border-collapse: collapse; padding-left: 5px;"><?php echo $codigo; ?></td>
									    <td style="border: 1px solid black; border-collapse: collapse;  padding-left: 5px;">No se encontro</td>
									 </tr>
								<?php
							} else {
							     
							}

						}

						////////////////////////////						
						?>
						</table>

						</div>
							<?php
						}

   					?>
					 <table class='table table-bordered'>
						<tr>
							<th class='text-center' colspan=9 >LISTA DE PRODUCTOS</th>
						</tr>
						<tr>
							<td>Imagen</td>
							<td>Nombre</td>
							<td class='text-center'>Codigo</td>
							<td class='text-center'>Almacen</td>
							<td class='text-center'>Tienda</td>
							<td class='text-center'>Ubicacion</td>
							<td class='text-center' style="background-color: #f1dbdb; border-color: #000; border-left: solid;"><strong>Vendidos</strong></td>
							<?php if (isset($ready)) {
								echo "<td class='text-center'>Tomados</td>";
							}else{
								echo "<td class='text-center'>Tomar</td>";
							}
							?>
							<td class='text-center'>Acción</td>
						</tr>

						 <form class="form-horizontal" method="post">

						<?php


						$nums=1;
						$nu=0;

						while ($row=mysqli_fetch_array($query)){
							$nu++;
							$id_producto=$row['id_producto'];
							$img=$row['img'];
							$codigo_producto=$row['codigo_producto'];
							$nombre_producto=$row['nombre_producto'];
							$stock=$row['stock'];
							$tienda=$row['tienda'];
							$ubicacion=$row['ubicacion'];
						?>	
						<tr class="ikon" style="padding: 0; margin: 0;">
							<td class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
								<a class="lightbox" href="#zoom<?php echo $id_producto;?>">
									<img class="img-responsive" src="<?php echo $img;?>" alt="<?php echo $nombre_producto;?>">
								</a>
								<div class="lightbox-target" id="zoom<?php echo $id_producto;?>" style="z-index: 4;">
									<img class="img-responsive" src="<?php echo $img;?>" alt="<?php echo $nombre_producto;?>">
									<a class="lightbox-close" href="#"></a>
								</div>
							</td>
							<td>
								<span class="thumb-name" style="line-height: 1; margin-top: 10px;"><strong><?php echo $nombre_producto;?></strong></span>
							</td>
							<td>
								<span title="Codigo de producto"><?php echo $codigo_producto;?></span>
							</td>
							<td class='text-center'>
								<span title="Current quantity"><?php echo number_format($stock); ?></span>
							</td>
							<td class='text-center'>
								<span title="tienda quantity"><?php echo number_format($tienda); ?></span>
							</td>
							<td class='text-center'>
								<span title="Ubicacion"><?php echo $ubicacion; ?></span>
							</td>
							<td class='col-lg-1 col-md-1 col-sm-1 col-xs-1 text-center' style="background-color: #f1dbdb; border-color: #000; border-left: solid;">
								<span title="Vendidos"><?php echo intval($qn[strval($codigo_producto)]); ?></span>
							</td>
							<?php 
								if (isset($ready)) {
									?>
									<td class='col-lg-1 col-md-1 col-sm-2 col-xs-2 text-center'>
										<span title="Tomados">Ready</span>
									</td>

									<?php
								}else{
									?>
									<td class='col-lg-1 col-md-1 col-sm-2 col-xs-2 text-center'>
										<input type="number" min="0" class="form-control" id="qty<?php echo $nu;?>" name="qty<?php echo $nu;?>" placeholder="QTY" required  maxlength="8" style="margin-top: 5px;" value="0">
									</td>

									<?php
								}
							?>
							
							<td>
								<input type="hidden" name="id_producto_<?php echo $nu;?>" value="<?php echo $id_producto;?>">
								<a class="thumbnail" href="producto.php?id=<?php echo $id_producto;?>" style="margin-top: 5px; text-align: center;" onclick="return confirm('¡Vas a salir de esta seccion!\n ¿Seguro que quieres ir a este producto ahora?')">IR
								</a>

							</td>
						</tr>	
								<?php
								if ($nums%6==0){
									echo "<div class='clearfix'></div>";
								}
								$nums++;
							}
							?>
							<input type="hidden" name="pickup" value="pickup">
							<input type="hidden" name="nu" value="<?php echo $nu; ?>">
						</form>  
					 </table>
                  </div>                                      
				</div>

			<!--************************************************************************ --> 

				<div class="clearfix"></div>
				<div class='row text-center'>
					<div ><?php
					 echo paginate($reload, $page, $total_pages, $adjacents);
					?></div>
				</div>
			
			<?php
		}
	}
?>
