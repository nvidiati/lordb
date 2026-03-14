<?php
/**
 * HTML2PDF Library - example
 *
 * HTML => PDF convertor
 * distributed under the LGPL License
 *
 * @package   Html2pdf
 * @author    Laurent MINGUET <webmaster@html2pdf.fr>
 * @copyright 2016 Laurent MINGUET
 */

if (isset($_SERVER['REQUEST_URI'])) {
    $generate = isset($_GET['make_pdf']);
    $bcode= isset($_GET['bcode']) ? $_GET['bcode'] : 'SIN BARCODE';
	$nombre= isset($_GET['nombre']) ? $_GET['nombre'] : 'Falta Nombre';
	$precio= isset($_GET['precio']) ? $_GET['precio'] : 'Falta Precio';
	$msrp= isset($_GET['msrp']) ? $_GET['msrp'] : ' ';
    $fecha= date("d-m-Y H:i:s");
    $qty= isset($_GET['qty']) ? $_GET['qty'] : 1;
	$size= isset($_GET['size']) ? $_GET['size'] : ' ';

	
    $url = dirname($_SERVER['REQUEST_URI']);
    if (substr($url, 0, 7)!=='http://') {
        $url = 'http://'.$_SERVER['HTTP_HOST'].$url;
    }
} else {
    $generate = true;
    $nom = 'spipu';
    $url = 'http://localhost/html2pdf/examples/';
}

//$nom = substr(preg_replace('/[^a-zA-Z0-9]/isU', '', $nom), 0, 26);
$url.= '/res/exemple09.png.php?px=5&amp;py=20';



if ($generate) {
    ob_start();
} else {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" >
        <title>Imprimir Etiquetas LORDISH</title>
        <link rel="stylesheet" type="text/css" href="style.css">
        <link href="https://fonts.googleapis.com/css?family=Archivo+Black" rel="stylesheet">
    </head>
	<body style="margin: 0px; padding: 0px;">
    <page backtop="0mm" backbottom="0mm" backleft="0mm" backright="0mm">
<?php
}
?>

<?php
    if ($generate) {

 //   $nom = urldecode($nom);
?>
    <?php 

    for($i = 0; $i < $qty; $i++){ 
    ?>

		<div class="contenedor" style="width: 115px; height: 200px; margin: 0 1px -20px 59px; padding: 0px;">
                <table style=" padding:0px; margin:0; width: 120px;">
                    <tr>
                        <td>
                            <div style="margin-bottom: 0px;"><img src="logo_etiqueta.png" width="123" height="35"></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 115px; height:52px; padding: 0;">
                            <p style="padding:0 2px; margin: 0; text-align:center; font-size: 11px; margin-bottom:5px;"><b><?php echo strtoupper($nombre);?></b></p>
							<p style="padding:0; margin: 0; text-align:center; font-size: 12px;"><b>SIZE: <?php echo strtoupper($size);?></b></p>
                        </td>
                    </tr>
                    <!-- <tr style="background-color: #c2c1c3;"> -->
                    <tr style="background-color: #fff8dc;">
                        <td style="width: 115px;">
                            <div style="width:100%; height:1px; background: #000;"></div>
                            <p style="padding:0px; margin-top:-12px; text-align:center; font-size: 9px;"><b>WWW.LORDISH.COM</b> <br/> <span style="font-size: 11px;">(809) 937-7411</span></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 115px;">
                            <div style="width:100%; height:1px; background: #000; margin-top:-3px;"></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 110px; text-align: center;">
                            <barcode type="<?php if (strlen($bcode)== 13){ echo 'EAN13';}else{echo 'UPCA';};?>" value="<?php echo strtoupper($bcode); ?>" style="color: #000; width: 117px; height: 20px; font-weight: normal; font-size: 2.5mm; padding: 0; margin: 0;"></barcode>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 115px; border-top: 1px; border-style:dashed;">
                            <p style="padding:0px; margin:0; text-align: center; font-size: 13px; line-height: 12px;"><b>RD$</b></p>
                            <p style="padding:0px; margin:0; text-align: center; font-size: 28px; line-height: 30px;"><b><?php echo strtoupper($precio); ?>.99</b></p>                        
                        </td>
                    </tr>
                </table>
		</div>
    <?php 
    }
    ?>
<!-- -->
<?php
    }
?>
<br>
<?php
    if ($generate) {
        $content = ob_get_clean();
        require_once($_SERVER['DOCUMENT_ROOT'].'/lordb/libraries/barcode/vendor/autoload.php');
        try
        { //  $width_in_mm = 1.366 * 25.4; 
          //  $height_in_mm = 2.248 * 25.4;
            $width_in_mm = 1.996 * 25.4; 
            $height_in_mm = 2.248 * 25.4;
            $html2pdf = new HTML2PDF('P', array($width_in_mm,$height_in_mm), 'en',false, 'ISO-8859-15',array(0, 0, 0, 0));
        //   $html2pdf = new HTML2PDF('P', 'A7', 'en',false, 'ISO-8859-15',array(0, 0, 0, 0));
            $html2pdf->writeHTML($content);
			$html2pdf->pdf->IncludeJS("print(true);");
            $html2pdf->Output('exemple09.pdf');
            exit;
        }
        catch(HTML2PDF_exception $e) {
            echo $e;
            exit;
        }
    }
?>
	</page>
    </body>
</html>
