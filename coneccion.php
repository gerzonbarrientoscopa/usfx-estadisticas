<?php
function coneccion()
{
	$connectID= mssql_connect("172.17.1.20",'usrweb','an0n1m0')
	   		or die("Error de contrase�a en Academica ");
	mssql_select_db("Academica",$connectID);
	return $connectID;
}
function coneccionestadisticas()
{
	$connectID= mssql_connect("172.17.1.20",'usrweb','an0n1m0')
	   		or die("Error de contrase�a en Academica ");
	mssql_select_db("Estadisticas",$connectID);
	return $connectID;
}
	
?>
