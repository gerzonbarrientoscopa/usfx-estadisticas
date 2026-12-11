<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<META NAME="Estadisticas de la USFX" CONTENT="">
<link rel="stylesheet" href="style.css" type="text/css">
<!--[if IE]>
  <link rel="stylesheet" type="text/css" href="ie.css" />
<![endif]-->
<script language="javascript">
window.status='Universidad San Francisco Xavier en cifras';
</script>
</HEAD>
<body>
<div id="maincol">
<?php
extract($_POST);
include("conexion.php");
$link=conexion();
//if (!isset($carrera)) {$carrera = 0;};
//if (!isset($gestion)) {$gestion = '2012';};

$gestion = '2022';

?>
<h2> <strong> Matriculados (REGULARES), TITULADOS EN GRADO y POSGRADO por GESTION </strong></h2>
<?php 
//	echo "<form name='datos' method='post'>";
//	$strSql="select * from Carreras order by NombreCortoCarrera";
//	$res=mssql_query($strSql,$link);
//	echo "Carrera: <select name='carrera' onChange='this.form.submit()' >";
//		echo "<option value='--'>elija... </option>";
//		while ($filas=mssql_fetch_array($res)){
//			echo "<option value=$filas[CodigoCarrera]";
//			if (trim($filas["CodigoCarrera"])==$carrera){ echo " selected ";}
//			echo ">$filas[NombreCortoCarrera]</option>";
//		}
//		echo "</select>";
//
//	$strSql="select distinct case when len(GestionAcademica)>4 then SUBSTRING(GestionAcademica,3,15) else GestionAcademica end GestionAcademica
//			from Programaciones
//			where CodigoCarrera = $carrera
//			order by 1 desc";
//	$res=mssql_query($strSql,$link);
//	echo "Gestion: <select name='gestion' onChange='this.form.submit()' >";
//	echo "<option value='--'>elija...</option>";
//	while ($filas=mssql_fetch_array($res)){
//		echo "<option value=$filas[GestionAcademica]";
//		if (trim($filas["GestionAcademica"])==$gestion){ echo " selected ";}
//		echo ">$filas[GestionAcademica]</option>";
//	}
//	echo "</select>";

//    $strSql = "select top 1 CodigoSistema from PlanesEstudios where CodigoCarrera= " . $carrera ." and CodigoEstadoPlanEstudios = 'V' order by NumeroPlanEstudios asc";
//    $res=mssql_query($strSql,$link);
//    $fila = mssql_fetch_array($res);
//    $codigoSistema = $fila["CodigoSistema"];
//
//	echo "</form>";
?>
<p>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b>Gestion</b></td>
        <td align='center' class='fila_titulo' colspan="3"><b>Cantidades</b></td>
	</tr>
	<tr>
		<td align='center' class='fila_titulo'><b>Matriculados</b></td>
		<td align='center' class='fila_titulo'><b>Titulados en Grado</b></td>
		<td align='center' class='fila_titulo'><b>Titulados en Posgrado</b></td>
	</tr>
<?php
 	$strSql="exec EST_MatriculadosTitulados '" . $gestion . "'";
    //echo $strSql;
	$result=mssql_query($strSql,$link);
	while ($fresult=mssql_fetch_array($result)) {// recorrido de los resultados
		echo "<tr>";
		echo "<td align='left'><font size=2 >" . $fresult[0] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[1] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[2] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[3] . "</font></td>";
		echo "</tr>";
	}
?>

</table>
<?php include('pie.php');?>
</div>
</body>
</html>
