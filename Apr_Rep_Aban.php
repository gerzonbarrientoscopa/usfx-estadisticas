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
Aprobados, reprobados y abandonos por gesti&oacute;n y modalidad
</strong></h2>
<?php
  include("Eleccion.php");
  $codigocarrera=$_POST["codigocarrera"];
  $gestionacademica=$_POST["gestionacademica"];
  $codigomodalidadcurso=$_POST["codigomodalidadcurso"];
  $sql="select a.*,
  nombrecateoriaDocente=case codigocondicionlaboral  when 'DCS' THEN 'SUPLENTE'
  when 'TIT' THEN 'TITULAR'
  when 'DCF' THEN 'CONTRATO FIJO'
  when 'DCC' THEN 'CONTRATO CONTINUO'
  when 'inV' THEN 'INVITADO'
  ELSE 'AD-HONOREN O NO DECLARADO'
  END, codigocondicionlaboral
  
  from Apr_Rep_aba_DocentesMateriaGrupo  a left join [172.17.1.30].rrhh.dbo.vcargashorarias d
  on (a.codigocarrera=d.codigocarrera
  and a.idpersona collate modern_spanish_ci_as=d.idpersona
  and a.siglamateria collate modern_spanish_ci_as=d.siglamateria
  AND A.GRUPO collate modern_spanish_ci_as=D.GRUPO
  AND D.TIPOGRUPO='T'
  )
  
  where a.codigocarrera='$codigocarrera' and a.gestionacademica='$gestionacademica' and a.codigomodalidadcurso='$codigomodalidadcurso'
  order by a.curso,a.siglamateria, a.grupo";
  //echo $sql;
  $consulta=mssql_query($sql,coneccionestadisticas());

?>
<a href="aprRepAb_pdf.php?codigocarrera=<?php echo $codigocarrera;?>&gestionacademica=<?php echo $gestionacademica;?>
&codigomodalidadcurso=<?php echo $codigomodalidadcurso;?>" target="_blank"><img src="images/icon_pdf.gif" alt="&gt;" width="16" border="0" height="16">PDF</a>
<a href="aprRepAb_xls.php?codigocarrera=<?php echo $codigocarrera;?>&gestionacademica=<?php echo $gestionacademica;?>
&codigomodalidadcurso=<?php echo $codigomodalidadcurso;?>" target="_blank"><img src="images/excel.gif" alt="&gt;" width="16" border="0" height="16">XLS</a>

<table border="1" cellpadding="0" width="98%" bgcolor="#FFFFFF" align="center"  bordercolor="#666666"  cellspacing="0">
  <tr>
    <td width="3%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Nro</strong></td>
    <td width="22%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Asignatura</strong></td>
    <td width="5%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Curso</strong></td>
    <td width="5%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Grupo</strong></td>
    <td width="24%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Docente</strong></td>
    <td width="9%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Categoria</strong></td>
    <td colspan="12" class="fila_titulo" align="center" valign="middle"><strong>Nro de Alumnos </strong></td>
  </tr>
  <tr>
      <td width="13%" class="fila_titulo" align="center" valign="middle"><strong>Progr Mas</strong></td>
      <td width="13%" class="fila_titulo" align="center" valign="middle"><strong>Progr Fem</strong></td>
      <td width="13%" class="fila_titulo" align="center" valign="middle"><strong>Progr</strong></td>
      <td width="3%" class="fila_titulo" align="center" valign="middle"><strong>Apr Mas</strong></td>
      <td width="3%" class="fila_titulo" align="center" valign="middle"><strong>Apr Fem</strong></td>
      <td width="3%" class="fila_titulo" align="center" valign="middle"><strong>Apr</strong></td>
      <td width="5%" class="fila_titulo" align="center" valign="middle"><strong>Repr Mas</strong></td>
      <td width="5%" class="fila_titulo" align="center" valign="middle"><strong>Repr Fem</strong></td>
      <td width="5%" class="fila_titulo" align="center" valign="middle"><strong>Repr</strong></td>
      <td width="11%" class="fila_titulo" align="center" valign="middle"><strong>Aba Mas</strong></td>
      <td width="11%" class="fila_titulo" align="center" valign="middle"><strong>Aba Fem</strong></td>
      <td width="11%" class="fila_titulo" align="center" valign="middle"><strong>Aba</strong></td>
  </tr>
 <?php $i=1;
 	while ($fconsulta=mssql_fetch_array($consulta))
	{
		echo "<tr><td align='center'>$i</td>
		<td>$fconsulta[NombreMateria]</td>
				<td align='center'>$fconsulta[Curso]</td>
				<td align='center'>$fconsulta[Grupo]</td>
				<td>$fconsulta[NombreDocente]</td>
				<td>$fconsulta[nombrecateoriaDocente]</td>
				<td align='center'>$fconsulta[ProgramadosMas]</td>
				<td align='center'>$fconsulta[ProgramadosFem]</td>
				<td align='center'>$fconsulta[Programados]</td>
				<td align='center'>$fconsulta[AprobadosMas]</td>
				<td align='center'>$fconsulta[AprobadosFem]</td>
				<td align='center'>$fconsulta[Aprobados]</td>
				<td align='center'>$fconsulta[ReprobadosMas]</td>
				<td align='center'>$fconsulta[ReprobadosFem]</td>
				<td align='center'>$fconsulta[Reprobados]</td>
				<td align='center'>$fconsulta[AbandonosMas]</td>
				<td align='center'>$fconsulta[AbandonosFem]</td>
				<td align='center'>$fconsulta[Abandonos]</td></tr>";
	$i++;
	}
 
 ?>
</table><br /><br /><br /><br /><br />
<?php include('pie.php');?>
</div>
</body>
</html>
