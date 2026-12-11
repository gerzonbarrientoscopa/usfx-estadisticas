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
if (isset($carrera)) {
    $datos=explode('-',$carrera);
    $carrera = $datos[0];
    $sede =$datos[1];
}
else
{
    $carrera=0;
    $sede='0';
}

//if (!isset($gestion)) {$gestion = '';};
    $sqlStr = "select year(getdate())-5 Semilla";
    $res=mssql_query($sqlStr,$link);
    $fila=mssql_fetch_array($res);
    $gestion = $fila["Semilla"];
    //echo "gestion: " . $gestion;
    //$gestion = '2013';
?>
<h2> <strong> Eficacia --- Formulario A-3 </strong></h2>
<?php 
	echo "<form name='datos' method='post'>";
	$strSql="SELECT c.CodigoCarrera,NombreCortoCarrera = NombreCortoCarrera +'('+ NombreSede+')', s.CodigoSede
             FROM  Carreras c,carrerasSedes cs,  sedes s
             WHERE c.codigocarrera=cs.codigocarrera
                AND cs.codigoSede=s.codigoSede
            ORDER BY  NombreCortoCarrera";
	$res=mssql_query($strSql,$link); 

	echo "Carrera: <select name='carrera' onChange='this.form.submit()' >";
		echo "<option value='--'>elija... </option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value='".$filas['CodigoCarrera']."-".$filas['CodigoSede']."'";
           
			if (trim($filas["CodigoCarrera"]).'-'.trim($filas["CodigoSede"])==$carrera.'-'.$sede){ echo " selected ";}
			echo ">$filas[NombreCortoCarrera]</option>";
		}
		echo "</select>";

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

    $strSql = "select top 1 CodigoSistema from PlanesEstudios where CodigoCarrera= " . $carrera ." and CodigoEstadoPlanEstudios = 'V' order by NumeroPlanEstudios asc";
    $res=mssql_query($strSql,$link);
    $fila = mssql_fetch_array($res);
    $codigoSistema = $fila["CodigoSistema"];

	echo "</form>";
?>
<p>
<strong>Formulario A-3 <br>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b>A&ntilde;o de Ingreso</b></td>
        <?php if ($codigoSistema == 'A'){?>
            <td align='center' class='fila_titulo' colspan="5"><b>Nro. de estudiantes por curso/semestre de la misma generacion</b></td>
        <?php } else {?>
            <td align='center' class='fila_titulo' colspan="10"><b>Nro. de estudiantes por curso/semestre de la misma generacion</b></td>
        <?php } ?>
		<td align='center' class='fila_titulo' colspan="7"><b>Nro. Graduados en a&ntilde;os</b></td>
	</tr>
	<tr>
		<td align='center' class='fila_titulo'><b>1ro.</b></td>
		<td align='center' class='fila_titulo'><b>2do.</b></td>
		<td align='center' class='fila_titulo'><b>3ro.</b></td>
		<td align='center' class='fila_titulo'><b>4to.</b></td>
		<td align='center' class='fila_titulo'><b>5to.</b></td>
        <?php if ($codigoSistema == 'S'){?>
            <td align='center' class='fila_titulo'><b>6to.</b></td>
            <td align='center' class='fila_titulo'><b>7mo.</b></td>
            <td align='center' class='fila_titulo'><b>8vo.</b></td>
            <td align='center' class='fila_titulo'><b>9no.</b></td>
            <td align='center' class='fila_titulo'><b>10mo.</b></td>
        <?php }?>
        <td align='center' class='fila_titulo'><b>4</b></td>
        <td align='center' class='fila_titulo'><b>5</b></td>
        <td align='center' class='fila_titulo'><b>6</b></td>
        <td align='center' class='fila_titulo'><b>7</b></td>
        <td align='center' class='fila_titulo'><b>8</b></td>
        <td align='center' class='fila_titulo'><b>9</b></td>
        <td align='center' class='fila_titulo'><b>10</b></td>
	</tr>
<?php
//if ($agrupadoPor=='Ca'){
 	$strSql="exec [EST_Eficacia] '" . $gestion . "'," . $carrera.",'".$sede."'";
    //echo $strSql;
	$result=mssql_query($strSql,$link);
	while ($fresult=mssql_fetch_array($result)) {// recorrido de los resultados
		echo "<tr>";
		echo "<td align='left'><font size=2 >" . $fresult["Gestion"] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult["A1"] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult["A2"] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult["A3"] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult["A4"] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult["A5"] . "</font></td>";
        if ($codigoSistema == 'S') {
            echo "<td align='right'><font size=2 >" . $fresult["A6"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["A7"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["A8"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["A9"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["A10"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit4"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit5"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit6"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit7"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit8"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit9"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit10"] . "</font></td>";
        }
        else {
            echo "<td align='right'><font size=2 >" . $fresult["Tit4"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit5"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit6"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit7"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit8"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit9"] . "</font></td>";
            echo "<td align='right'><font size=2 >" . $fresult["Tit10"] . "</font></td>";
        }
		echo "</tr>";
	}
?>

</table>Nota: Se toma 5 gestiones anteriores<br><br><br>
<?php include('pie.php');?>
</div>
</body>
</html>
