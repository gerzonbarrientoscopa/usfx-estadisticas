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
$sqlStr = "select year(getdate())-5 Semilla";
$res=mssql_query($sqlStr,$link);
$fila=mssql_fetch_array($res);
$gestion = $fila["Semilla"];

?>
<h2> <strong> Relacion Docentes Estudiante --- Formulario A-4 </strong></h2>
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
<strong>Formulario A-4 <br>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b>Docente / Estudiante</b></td>
        <td align='center' class='fila_titulo' colspan="6"><b>Gestion</b></td>
	</tr>
	<tr>
		
		<td align='center' class='fila_titulo'><b>2020</b></td>
        <td align='center' class='fila_titulo'><b>2021</b></td>
        <td align='center' class='fila_titulo'><b>2022</b></td>
        <td align='center' class='fila_titulo'><b>2023</b></td>
		<td align='center' class='fila_titulo'><b>2024</b></td>
		<td align='center' class='fila_titulo'><b>2025</b></td>
	</tr>
<?php
	$Docente1 = 0; $Universitario1 = 0;
    $Docente2 = 0; $Universitario2 = 0;
    $Docente3 = 0; $Universitario3 = 0;
    $Docente4 = 0; $Universitario4 = 0;
    $Docente5 = 0; $Universitario5 = 0;
    $Docente6 = 0; $Universitario6 = 0;
 	$strSql="exec [EST_RelacionDocenteEstudiante] '" . $gestion . "'," . $carrera.",'".$sede."'";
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
        echo "<td align='right'><font size=2 >" . $fresult[6] . "</font></td>";
		echo "</tr>";
        if ($fresult[0] == 'DOCENTE'){
            $Docente1 = $fresult[1];
            $Docente2 = $fresult[2];
            $Docente3 = $fresult[3];
            $Docente4 = $fresult[4];
            $Docente5 = $fresult[5];
            $Docente6 = $fresult[6];
        }else{
            $Universitario1 = $fresult[1];
            $Universitario2 = $fresult[2];
            $Universitario3 = $fresult[3];
            $Universitario4 = $fresult[4];
            $Universitario5 = $fresult[5];
            $Universitario6 = $fresult[6];
        }
	}
	if ($Docente1 >0 && $Universitario1>0 ){
        echo "<tr>";
        echo "<td align='left'><font size=2 >RELACION</font></td>";
        echo "<td align='right'><font size=2 >" . round($Universitario1/$Docente1,2) . "</font></td>";
        echo "<td align='right'><font size=2 >" . round($Universitario2/$Docente2,2) . "</font></td>";
        echo "<td align='right'><font size=2 >" . round($Universitario3/$Docente3,2) . "</font></td>";
        echo "<td align='right'><font size=2 >" . round($Universitario4/$Docente4,2) . "</font></td>";
        echo "<td align='right'><font size=2 >" . round($Universitario5/$Docente5,2) . "</font></td>";
        echo "<td align='right'><font size=2 >" . round($Universitario6/$Docente6,2) . "</font></td>";
        echo "</tr>";
    }
?>

</table>Nota: Se toma las 5 gestiones Anteriores<br><br><br>
<?php include('pie.php');?>
</div>
</body>
</html>
