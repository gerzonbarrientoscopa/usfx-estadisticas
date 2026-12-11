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
//if (!isset($gestion)) {$gestion = '2012';};

$gestion = '2022';
$total1 = 0;
$total2 = 0;
$total3 = 0;
$total4 = 0;
$total5 = 0;
?>
<h2> <strong> Matriculados (REGULARES) por Departamentos de Bolivia (A-6) </strong></h2>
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

    $strSql = "select top 1 CodigoSistema from PlanesEstudios where CodigoCarrera= " . $carrera ." and CodigoEstadoPlanEstudios = 'V' order by NumeroPlanEstudios asc";
    $res=mssql_query($strSql,$link);
    $fila = mssql_fetch_array($res);
    $codigoSistema = $fila["CodigoSistema"];

	echo "</form>";
?>
<p>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b>Departamento</b></td>
        <td align='center' class='fila_titulo' colspan="5"><b>Gestion</b></td>
	</tr>
	<tr>
        <td align='center' class='fila_titulo'><b>2022</b></td>
		<td align='center' class='fila_titulo'><b>2023</b></td>
		<td align='center' class='fila_titulo'><b>2024</b></td>
		<td align='center' class='fila_titulo'><b>2025</b></td>
		<td align='center' class='fila_titulo'><b>2026</b></td>
	</tr>
<?php
 	$strSql="exec EST_MatriculadosPorDepatamentro '" . $gestion . "'," . $carrera.",'".$sede."'";
    //echo $strSql;
	$result=mssql_query($strSql,$link);
	while ($fresult=mssql_fetch_array($result)) {// recorrido de los resultados
		echo "<tr>";
		echo "<td align='left'><font size=2 >" . $fresult[0] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[1] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[2] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[3] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[4] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[5] . "</font></td>";
		echo "</tr>";
        $total1 = $total1 + $fresult[1];
        $total2 = $total2 + $fresult[2];
        $total3 = $total3 + $fresult[3];
        $total4 = $total4 + $fresult[4];
        $total5 = $total5 + $fresult[5];
	}
    echo "<tr>";
    echo "<td align='right' class='fila_titulo'>Totales</td>";
    echo "<td align='right' class='fila_titulo'>" . $total1 . "</td>";
    echo "<td align='right' class='fila_titulo'>" . $total2 . "</td>";
    echo "<td align='right' class='fila_titulo'>" . $total3 . "</td>";
    echo "<td align='right' class='fila_titulo'>" . $total4 . "</td>";
    echo "<td align='right' class='fila_titulo'>" . $total5 . "</td>";
    echo "</tr>";
?>

</table>
<?php include('pie.php');?>
</div>
</body>
</html>
