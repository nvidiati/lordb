<?php

require_once('../libraries/ImageManipulator.php'); // include ImageManipulator class
require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos

	 	/////// CAMBIANDO IMAGEN DE PRODUCTO //////////
if ( isset($_POST["imgchange"]) ) {
	if ( isset($_FILES["fileToUpload"])) {

            //if there was an error uploading the file
        if ($_FILES["fileToUpload"]["error"] > 0) {
            echo "ERROR: " . $_FILES["fileToUpload"]["error"] . "<br />";
         //   $error=1;

        }
        else {
             //Store file in directory "upload" with the name of "uploaded_file.txt"
        //    echo "File name: " . $_FILES['fileToUpload']['name'] . "<br />";
    	//	echo "File type: " . $_FILES['fileToUpload']['type'] . "<br />";
    	//	echo "File size: " . ($_FILES['fileToUpload']['size'] / 1024) . " Kb<br />";
    	//	echo "Temp path: " . $_FILES['fileToUpload']['tmp_name'];
        //    header ("Location: picking.php?nupick=1");
    		// array of valid extensions
		    $validExtensions = array('.jpg', '.jpeg', '.gif', '.png');
		    // get extension of the uploaded file
		    $fileExtension = strrchr($_FILES['fileToUpload']['name'], ".");
		    // check if file Extension is on the list of allowed ones
		    if (in_array($fileExtension, $validExtensions)) {
		    	$newNamePrefix = time() . '_';
		        $manipulator = new ImageManipulator($_FILES['fileToUpload']['tmp_name']);
		        // resizing to 200x200
       			$newImage = $manipulator->resample(800, 800);
		        // ***********************
		        $width  = $manipulator->getWidth();
		        $height = $manipulator->getHeight();
		        $centreX = round($width / 2);
		        $centreY = round($height / 2);
		        // our dimensions will be 200x130
		        $x1 = $centreX - 400; // 200 / 2
		        $y1 = $centreY - 320; // 130 / 2
		 
		        $x2 = $centreX + 400; // 200 / 2
		        $y2 = $centreY + 320; // 130 / 2
		 
		        // **********************
		        // center cropping to 200x130
		        $newImage = $manipulator->crop($x1, $y1, $x2, $y2);
		        // saving file to uploads folder
		        $manipulator->save('../img/images/' . $newNamePrefix . $_FILES['fileToUpload']['name']);
		        $imgname='img/images/' . $newNamePrefix . $_FILES['fileToUpload']['name'];
		        // almacenando en base de datos
		        if (isset($_GET['id'])){
		        	$id_producto=intval($_GET['id']);

		        	mysqli_query($con,"UPDATE products SET img='".$imgname."' WHERE id_producto='".$id_producto."'")or die('Error, query failed');
			     //   $query = "UPDATE products SET img='".$imgname."' WHERE id_producto='".$id_producto."'";
				//	mysql_query($con,$query) or die('Error, query failed'); 
					header ("Location: ../producto.php?id=".$id_producto);
			     //   echo '¡Imagen Subida! ...';
				}
		        
		        // we are renaming the file so we can upload files with the same name
        		// we simply put current timestamp in fron of the file name
		    //    $newName = time() . '_' . $_FILES['fileToUpload']['name'];
		    //    $destination = '../img/images/' . $newName;
		    //    if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $destination)) {
		    //        echo 'File ' .$newName. ' ¡Imagen Subida!';
		    //    }
		    } else {
		        echo 'Debes subir una imagen...';
		    }
 
        }

     }
 }
   /////// FIN CAMBIANDO IMAGEN DE PRODUCTO //////////

?>