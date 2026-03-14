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
         $q = mysqli_real_escape_string($con,(strip_tags($_REQUEST['q'], ENT_QUOTES)));
		 $id_categoria =intval($_REQUEST['id_categoria']);
		 $aColumns = array('codigo_producto', 'nombre_producto');//Columnas de busqueda
		 $sTable = "products";
		 $sWhere = "";
		
			$sWhere = "WHERE (";
			for ( $i=0 ; $i<count($aColumns) ; $i++ )
			{
				$sWhere .= $aColumns[$i]." LIKE '%".$q."%' OR ";
			}
			$sWhere = substr_replace( $sWhere, "", -3 );
			$sWhere .= ')';
		
		if ($id_categoria>0){
			$sWhere .=" and id_categoria='$id_categoria'";
		}
		$sWhere.=" order by id_producto desc";
		include 'pagination.php'; //include pagination file
		//pagination variables
		$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
		$per_page = 50; //how much records you want to show
		$adjacents  = 4; //gap between pages after number of adjacents
		$offset = ($page - 1) * $per_page;
		//Count the total number of row in your table*/
		$count_query   = mysqli_query($con, "SELECT count(*) AS numrows FROM $sTable  $sWhere");
		$row= mysqli_fetch_array($count_query);
		$numrows = $row['numrows'];
		$total_pages = ceil($numrows/$per_page);
		$reload = './productos.php';
		//main query to fetch the data
		$sql="SELECT * FROM  $sTable $sWhere LIMIT $offset,$per_page";
		$query = mysqli_query($con, $sql);
		//loop through fetched data
		if ($numrows>0){
			
			?>
			 
			<!--************************************************************************ -->  
			<div class="col-sm-12 text-left">
                  <div class="row">

   
					 <table class='table table-bordered'>
						<tr>
							<th class='text-center' colspan=9 >LISTA DE PRODUCTOS</th>
						</tr>
						<tr>
							<td>Imagen</td>
							<td>Nombre</td>
							<td class='text-center'>Size</td>
							<td class='text-center'>Codigo</td>
							<td class='text-center'>Almacen</td>
							<td class='text-center'>Tienda</td>
							<td class='text-center'>Ubicacion</td>
							<td class='text-center'>Venta</td>
							<td class='text-center'>Acción</td>
						</tr>

						<!-- <form class="form-horizontal" method="post"> -->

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
							$precio_producto=$row['precio_producto'];
							$ubicacion=$row['ubicacion'];
							$size=$row['size'];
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
							<td class='text-center'>
								<span title="Size de producto"><?php echo $size;?></span>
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
							<td class='col-lg-1 col-md-1 col-sm-2 col-xs-2 text-center'>
								<span title="Precio de venta"><?php echo "$".$precio_producto.".99"; ?></span>
							</td>
							<td>
								<input type="hidden" name="id_producto_<?php echo $nu;?>" value="<?php echo $id_producto;?>">
								<a class="thumbnail" href="producto.php?id=<?php echo $id_producto;?>" style="margin-top: 5px; text-align: center;">VER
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
							<!--
							<input type="hidden" name="pickup" value="pickup">
							<input type="hidden" name="nu" value="<?php echo $nu; ?>">
						</form>  
						-->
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
