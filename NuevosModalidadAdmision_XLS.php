<?php
header("Content-type: application/vnd.ms-excel"); 
header("Content-Disposition: attachment; filename=estadistica.xls"); 

if (isset($_POST['datos'])) $datos=$_POST['datos']; else $datos='';
	$tabla=urldecode($datos);
	echo $tabla;
echo "<br>";

$hora=date("d/m/Y H:i:s");
echo "Impreso en Fecha: $hora"; 
?>