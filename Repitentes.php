<?php
session_start();
?>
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
<h2> <strong>
Repitentes por asignatura, gesti&oacute;n y modalidad
</strong></h2>
<?php  include("Eleccion.php");
$codigocarrera=$_POST["codigocarrera"];
$gestionacademica=$_POST["gestionacademica"];
$codigomodalidadcurso=$_POST["codigomodalidadcurso"];

$sql="Select * 
from Repetidaspormateria 
where codigocarrera='$codigocarrera' 
and gestionacademica='$gestionacademica' 
and codigomodalidadcurso='$codigomodalidadcurso'
order by curso, nombremateria";
//echo $sql;
$consulta=mssql_query($sql,coneccionestadisticas());

?>
<a href="aprRepAb_pdf.php?codigocarrera=<?php echo $codigocarrera;?>&gestionacademica=<?php echo $gestionacademica;?>
&codigomodalidadcurso=<?php echo $codigomodalidadcurso;?>" target="_blank"><img src="images/icon_pdf.gif" alt="&gt;" width="16" border="0" height="16"></a><a href="repitentes_pdf.php?codigocarrera=<?php echo $codigocarrera;?>&gestionacademica=<?php echo $gestionacademica;?>
&codigomodalidadcurso=<?php echo $codigomodalidadcurso;?>" target="_blank">PDF</a>
<a href="aprRepAb_xls.php?codigocarrera=<?php echo $codigocarrera;?>&gestionacademica=<?php echo $gestionacademica;?>
&codigomodalidadcurso=<?php echo $codigomodalidadcurso;?>" target="_blank"><img src="images/excel.gif" alt="&gt;" width="16" border="0" height="16"></a><a href="repitentes_xls.php?codigocarrera=<?php echo $codigocarrera;?>&gestionacademica=<?php echo $gestionacademica;?>
&codigomodalidadcurso=<?php echo $codigomodalidadcurso;?>" target="_blank">XLS</a>
<br><br>
<table border="1" cellpadding="0" width="98%" bgcolor="#FFFFFF" align="center"  bordercolor="#666666"  cellspacing="0">
  <tr>
    <td width="4%" class="fila_titulo" align="center" valign="middle"><strong>Nro</strong></td>
    <td width="14%" class="fila_titulo" align="center" valign="middle"><strong>Sigla Materia</strong></td>
    <td width="39%" class="fila_titulo" align="center" valign="middle"><strong>Asignatura</strong></td>
    <td width="7%" class="fila_titulo" align="center" valign="middle"><strong>Npe</strong></td>
    <td width="7%" class="fila_titulo" align="center" valign="middle"><strong>Curso</strong></td>
    <td width="23%" class="fila_titulo" align="center" valign="middle"><strong>N&ordm; de alumnos que repite la materia </strong></td>
    <td width="13%" class="fila_titulo" align="center" valign="middle"><strong>Promedio de Frecuencia</strong></td>
  </tr>
  <?php $i=1;
while ($fconsulta=mssql_fetch_array($consulta))
	{
		echo "<tr><td>$i</td>
		<td>$fconsulta[SiglaMateria]</td>
		<td>$fconsulta[NombreMateria]</td>
		<td align='center'>$fconsulta[NumeroPlanEstudios]</td>
		<td align='center'>$fconsulta[Curso]</td>
		<td align='center'>$fconsulta[Repetidas]</td>
		<td align='center'>$fconsulta[Frecuencia]</td>
		</tr>";
				$i++;
	}
 
 ?>
</table>
<br /><br /><br /><br /><br /><br />
<?php include('pie.php');?>
</div>
</body>
</html>