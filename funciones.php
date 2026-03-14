<?php 
function get_row($table,$row, $id, $equal){
	global $con;
	$query=mysqli_query($con,"select $row from $table where $id='$equal'");
	$rw=mysqli_fetch_array($query);
	$value=$rw[$row];
	return $value;
}
function guardar_historial($id_producto,$user_id,$fecha,$nota,$reference,$quantity,$ubicacion){
	global $con;
	$sql="INSERT INTO historial (id_historial, id_producto, user_id, fecha, nota, referencia, cantidad, ubicacion)
	VALUES (NULL, '$id_producto', '$user_id', '$fecha', '$nota', '$reference', '$quantity', '$ubicacion');";
	$query=mysqli_query($con,$sql);
	
	
}
function agregar_lista_productos($codigo_producto,$nombre_producto,$fecha,$precio,$qty,$categoria,$ubicacion,$msrp,$xmayor,$tienda,$img,$total,$size){
	set_time_limit(300);
	global $con;
	
	$sql="REPLACE INTO products (`id_producto`,`codigo_producto`,`nombre_producto`,`date_added`,`precio_producto`,`stock`,`id_categoria`,`ubicacion`,`msrp`,`xmayor`,`tienda`,`img`,`total`,`size`) VALUES (NULL,'$codigo_producto','$nombre_producto','$fecha','$precio','$qty','$categoria','$ubicacion','$msrp','$xmayor','$tienda','$img','$total','$size');";

	$query=mysqli_query($con,$sql);
	
	
}
function agregar_stock($id_producto,$quantity){
	global $con;
	$update=mysqli_query($con,"update products set stock=stock+'$quantity' where id_producto='$id_producto'");
	if ($update){
			return 1;
	} else {
		return 0;
	}	
		
}
function agregar_tienda($id_producto,$quantity){
	global $con;
	$update=mysqli_query($con,"update products set tienda=tienda+'$quantity' where id_producto='$id_producto'");
	if ($update){
			return 1;
	} else {
		return 0;
	}	
		
}
function eliminar_stock($id_producto,$quantity){
	global $con;
	$update=mysqli_query($con,"update products set stock=stock-'$quantity' where id_producto='$id_producto'");
	if ($update){
			return 1;
	} else {
		return 0;
	}	
		
}
function eliminar_tienda($id_producto,$quantity){
	global $con;
	$update=mysqli_query($con,"update products set tienda=tienda-'$quantity' where id_producto='$id_producto'");
	if ($update){
			return 1;
	} else {
		return 0;
	}	
		
}
?>