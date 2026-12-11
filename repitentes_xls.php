<?php
header("Content-type: application/vnd.ms-excel"); 
header("Content-Disposition: attachment; filename=repitentes.xls"); 

include("coneccion.php");
$conectar=coneccion();

$cual=trim($_GET['dia']);
$anio=date("Y");
$codigocarrera=$_GET[codigocarrera];
$gestionacademica=$_GET[gestionacademica];
$codigomodalidadcurso=$_GET[codigomodalidadcurso];

	$sql="select nombrecarrera,nombremodalidadcurso from carreras c, modalidadescursos mc
	 where codigocarrera='$codigocarrera'
	 and codigomodalidadcurso='$codigomodalidadcurso'";
	$ejecutar=mssql_query($sql);
	$carrera=mssql_fetch_array($ejecutar);
	$nombrecarrera=$carrera[0];
	$nombremodalidadcurso=$carrera[1];

?>
<table width="100%">
<tr><td colspan="6" align="center">
<font size="+2" >UNIVERSIDAD MAYOR REAL Y PONTIFICIA DE SAN FRANCISCO XAVIER DE CHUQUISACA</font></td></tr>
<tr>
  <td align="center" colspan="6"><font size="+1" ><strong>REPITENTES POR MATERIA</strong>  </font></td>
</tr>
</table><br />
<strong>Carrera</strong>:<? echo $nombrecarrera; ?><br />
<strong>Gestion Academica</strong>:<? echo $gestionacademica; ?><br>
<strong>Modalidad Curso</strong>:<? echo $nombremodalidadcurso; ?><br />


<table border="1" cellpadding="0" cellspacing="0" width="100%" id="f1">
<tr align="center" bgcolor="#CDDBEB"><td width="4%"><strong>No</strong></td>
<td width="16%" ><strong>Sigla Materia </strong></td>
<td width="37%"><strong>Asignatura</strong></td>
<td width="15%"><strong>Npe</strong></td>
<td width="15%"><strong>Curso</strong></td>
<td width="28%"><div align="center"><strong>N&uacute;mero de alumnos que repite la materia</strong></div>
<td width="28%"><div align="center"><strong>Promedio de Frecuencia</strong></div>
</td>


<? 
$sql="Select * 
from Repetidaspormateria 
where codigocarrera='$codigocarrera' 
and gestionacademica='$gestionacademica' 
and codigomodalidadcurso='$codigomodalidadcurso'
order by curso, nombremateria";
//echo $sql;
$consulta=mssql_query($sql,coneccionestadisticas());
$i=1;
while ($fconsulta=mssql_fetch_array($consulta))
	{
		echo "<tr><td>$i</td>
		<td>$fconsulta[SiglaMateria]</td>
				<td>$fconsulta[NombreMateria]</td>
				<td>$fconsulta[NumeroPlanEstudios]</td>
				<td>$fconsulta[Curso]</td>
				<td>$fconsulta[Repetidas]</td>
				<td>$fconsulta[Frecuencia]</td>
				</tr>";
				$i++;
	}
 
 ?>
</table>
<?
$hora=date("d/m/Y H:i:s");
echo "CopyRight ® 2009 DTIC<br> Impreso en Fecha: $hora" 
?>